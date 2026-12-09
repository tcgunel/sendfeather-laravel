# Changelog

## 0.1.1

- The mail transport now sends attachments. It previously left them out of every email.
- An inline image (`$message->embed()`) now fails the send with a `TransportException` instead
  of going out as a broken `cid:` reference; Sendfeather's HTTP API can't send inline images
  yet. Attach the image or link a hosted one instead.
- Empty `cc`, `bcc`, `headers` and `attachments` are no longer sent.

## 0.1.0

- The `sendfeather` mail transport and the `Sendfeather` API client.
