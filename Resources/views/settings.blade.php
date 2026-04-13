@php
    $settings = $gateway ? $gateway->getSettings() : [];
    if (empty($settings)) {
        $settings = ['partnerToken' => '', 'webhookSecret' => ''];
    }
@endphp

<x-forms.field>
    <x-forms.label for="settings__partnerToken" required>Partner Token:</x-forms.label>
    <x-fields.input name="settings__partnerToken" id="settings__partnerToken" type="password"
        value="{{ request()->input('settings__partnerToken', $settings['partnerToken']) }}"
        placeholder="Partner Token from C4S" required />
</x-forms.field>

<x-forms.field>
    <x-forms.label for="settings__webhookSecret" required>Webhook Secret:</x-forms.label>
    <x-fields.input name="settings__webhookSecret" id="settings__webhookSecret" type="password"
        value="{{ request()->input('settings__webhookSecret', $settings['webhookSecret']) }}"
        placeholder="Webhook secret for signature verification" required />
</x-forms.field>
