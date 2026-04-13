<?php

namespace Omnipay\C4SPay\Message;

use Omnipay\Common\Message\AbstractResponse;

class CompletePurchaseResponse extends AbstractResponse
{
    public function isSuccessful(): bool
    {
        $status = $this->data['status'] ?? ($this->data['data']['status'] ?? null);

        return $status === 'COMPLETED';
    }

    public function getTransactionId(): ?string
    {
        return $this->data['customId']
            ?? $this->data['data']['customId']
            ?? $this->data['custom_id']
            ?? null;
    }

    public function getTransactionReference(): ?string
    {
        return $this->data['id']
            ?? $this->data['data']['id']
            ?? $this->data['deal_id']
            ?? null;
    }

    public function getAmount(): ?string
    {
        $price = $this->data['price']
            ?? $this->data['data']['price']
            ?? null;

        if (is_array($price)) {
            return $price['value'] ?? null;
        }

        return $price;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getMessage(): ?string
    {
        if (!$this->isSuccessful()) {
            $status = $this->data['status'] ?? ($this->data['data']['status'] ?? 'unknown');
            return 'C4S deal status: ' . $status;
        }

        return null;
    }
}
