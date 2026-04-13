<?php

namespace Omnipay\C4SPay\Message;

use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\RedirectResponseInterface;

class PurchaseResponse extends AbstractResponse implements RedirectResponseInterface
{
    public function isSuccessful(): bool
    {
        return !empty($this->data['success']) && !empty($this->data['redirectUrl']);
    }

    public function isRedirect(): bool
    {
        return $this->isSuccessful();
    }

    public function getRedirectUrl(): string
    {
        return $this->data['redirectUrl'] ?? '';
    }

    public function getRedirectMethod(): string
    {
        return 'GET';
    }

    public function getRedirectData(): ?array
    {
        return null;
    }

    public function getMessage(): ?string
    {
        return $this->data['error'] ?? null;
    }
}
