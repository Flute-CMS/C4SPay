<?php

namespace Flute\Modules\C4SPay\Omnipay;

use Flute\Core\Modules\Payments\Drivers\AbstractOmnipayDriver;

class C4SPayDriver extends AbstractOmnipayDriver
{
    public ?string $adapter = 'C4SPay';

    public ?string $name = 'C4S (c4.skin)';

    public ?string $settingsView = 'flute-c4spay::settings';

    public function getValidationRules(): array
    {
        return [
            'settings__partnerToken' => ['required', 'string', 'max-str-len:255'],
            'settings__webhookSecret' => ['required', 'string', 'max-str-len:255'],
        ];
    }
}
