<?php

namespace Omnipay\C4SPay\Message;

use Omnipay\Common\Exception\InvalidRequestException;

class CompletePurchaseRequest extends AbstractRequest
{
    private const MAX_WEBHOOK_AGE = 300;

    public function getData(): array
    {
        $rawBody = $this->httpRequest->getContent();

        $this->verifySignature($rawBody);

        $data = json_decode($rawBody, true);

        if (!is_array($data)) {
            throw new InvalidRequestException('C4S webhook: invalid JSON payload');
        }

        return $data;
    }

    public function sendData($data)
    {
        return $this->response = new CompletePurchaseResponse($this, $data);
    }

    protected function verifySignature(string $rawBody): void
    {
        $secret = $this->getWebhookSecret();
        if (empty($secret)) {
            throw new InvalidRequestException('C4S webhook: webhook secret is not configured');
        }

        $signature = $this->httpRequest->headers->get('X-Webhook-Signature', '');
        $timestamp = $this->httpRequest->headers->get('X-Webhook-Timestamp', '');

        if (empty($signature) || empty($timestamp)) {
            throw new InvalidRequestException('C4S webhook: missing signature or timestamp headers');
        }

        if (!ctype_digit($timestamp)) {
            throw new InvalidRequestException('C4S webhook: invalid timestamp format');
        }

        $age = abs(time() - (int) $timestamp);
        if ($age > self::MAX_WEBHOOK_AGE) {
            throw new InvalidRequestException(
                'C4S webhook: timestamp too old (' . $age . 's), possible replay attack'
            );
        }

        $signedPayload = $timestamp . '.' . $rawBody;
        $expected = hash_hmac('sha256', $signedPayload, $secret);

        if (!hash_equals($expected, $signature)) {
            throw new InvalidRequestException('C4S webhook: invalid signature');
        }
    }
}
