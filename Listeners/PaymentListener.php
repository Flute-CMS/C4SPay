<?php

namespace Flute\Modules\C4SPay\Listeners;

class PaymentListener
{
    public static function registerC4SPay()
    {
        app()->getLoader()->addPsr4('Omnipay\\C4SPay\\', module_path('C4SPay', 'Omnipay/'));
        app()->getLoader()->register();
    }
}
