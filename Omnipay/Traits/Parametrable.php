<?php

namespace Omnipay\C4SPay\Traits;

trait Parametrable
{
    public function setPartnerToken($value)
    {
        return $this->setParameter('partnerToken', $value);
    }

    public function getPartnerToken()
    {
        return $this->getParameter('partnerToken');
    }

    public function setWebhookSecret($value)
    {
        return $this->setParameter('webhookSecret', $value);
    }

    public function getWebhookSecret()
    {
        return $this->getParameter('webhookSecret');
    }

    public function setUserId($value)
    {
        return $this->setParameter('userId', $value);
    }

    public function getUserId()
    {
        return $this->getParameter('userId');
    }
}
