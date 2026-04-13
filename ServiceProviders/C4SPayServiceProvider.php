<?php

namespace Flute\Modules\C4SPay\ServiceProviders;

use Flute\Core\Modules\Payments\Events\RegisterPaymentFactoriesEvent;
use Flute\Core\Modules\Payments\Factories\PaymentDriverFactory;
use Flute\Core\Support\ModuleServiceProvider;
use Flute\Modules\C4SPay\Listeners\PaymentListener;
use Flute\Modules\C4SPay\Omnipay\C4SPayDriver;

class C4SPayServiceProvider extends ModuleServiceProvider
{
    public array $extensions = [];

    public function boot(\DI\Container $container): void
    {
        $this->bootstrapModule();
        $this->loadViews('Resources/views', 'flute-c4spay');
        app(PaymentDriverFactory::class)->register('C4SPay', C4SPayDriver::class);
        events()->addDeferredListener(RegisterPaymentFactoriesEvent::NAME, [PaymentListener::class, 'registerC4SPay']);
    }

    public function register(\DI\Container $container): void
    {
    }
}
