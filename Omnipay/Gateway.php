<?php

namespace Omnipay\C4SPay;

use Omnipay\Common\AbstractGateway;
use Omnipay\C4SPay\Traits\Parametrable;

class Gateway extends AbstractGateway
{
    use Parametrable;

    private const MAX_WEBHOOK_AGE_SECONDS = 300;

    public function getName(): string
    {
        return 'C4SPay';
    }

    public function getDefaultParameters(): array
    {
        return [
            'partnerToken' => '',
            'webhookSecret' => '',
        ];
    }

    public function getMaxWebhookAge(): int
    {
        return self::MAX_WEBHOOK_AGE_SECONDS;
    }

    public function purchase(array $parameters = [])
    {
        return $this->createRequest('\Omnipay\\C4SPay\\Message\\PurchaseRequest', $parameters);
    }

    public function completePurchase(array $parameters = [])
    {
        return $this->createRequest('\Omnipay\\C4SPay\\Message\\CompletePurchaseRequest', $parameters);
    }
}
