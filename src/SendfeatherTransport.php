<?php

namespace Sendfeather\Laravel;

use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class SendfeatherTransport extends AbstractTransport
{
    public function __construct(private SendfeatherClient $client)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $original = $message->getOriginalMessage();

        if (! $original instanceof Email) {
            $original = Email::create($original);
        }

        $attachments = $this->attachments($original);

        $this->client->send(array_filter([
            'from' => $this->stringAddress($original->getFrom()[0]),
            'to' => array_map($this->stringAddress(...), $original->getTo()),
            'cc' => array_map($this->stringAddress(...), $original->getCc()),
            'bcc' => array_map($this->stringAddress(...), $original->getBcc()),
            'reply_to' => $original->getReplyTo() ? $this->stringAddress($original->getReplyTo()[0]) : null,
            'subject' => $original->getSubject() ?? '',
            'html' => $original->getHtmlBody(),
            'text' => $original->getTextBody(),
            'headers' => $this->customHeaders($original),
            'attachments' => $attachments,
        ], fn ($value) => $value !== []));
    }

    public function __toString(): string
    {
        return 'sendfeather';
    }

    private function stringAddress(Address $address): string
    {
        return $address->getName()
            ? $address->getName().' <'.$address->getAddress().'>'
            : $address->getAddress();
    }

    /**
     * Sendfeather's HTTP API has no field for inline (cid:) images, so an
     * embedded image is refused rather than sent as a broken reference.
     *
     * @return array<int, array{filename: string, content: string, content_type: string}>
     */
    private function attachments(Email $email): array
    {
        return array_map(function ($part) {
            $filename = $part->getFilename() ?? 'attachment';

            if ($part->getDisposition() === 'inline') {
                throw new TransportException("Sendfeather's HTTP API can't send the inline image \"{$filename}\" yet; attach it instead of embedding it, or link a hosted image.");
            }

            return [
                'filename' => $filename,
                'content' => base64_encode($part->getBody()),
                'content_type' => $part->getContentType(),
            ];
        }, $email->getAttachments());
    }

    /**
     * @return array<string, string>
     */
    private function customHeaders(Email $email): array
    {
        $reservedHeaders = [
            'bcc',
            'cc',
            'content-transfer-encoding',
            'content-type',
            'date',
            'from',
            'message-id',
            'mime-version',
            'reply-to',
            'sender',
            'subject',
            'to',
        ];

        return collect($email->getHeaders()->all())
            ->reject(fn ($header) => in_array(strtolower($header->getName()), $reservedHeaders, true))
            ->mapWithKeys(fn ($header) => [$header->getName() => $header->getBodyAsString()])
            ->all();
    }
}
