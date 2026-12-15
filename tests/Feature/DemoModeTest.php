<?php

use App\Filament\Pages\Settings;

it('keeps the demo login closed on a normal installation', function () {
    $this->post('/demo')->assertStatus(404);
});

it('refuses to erase data when demo mode is off', function () {
    $this->artisan('gymmunim:demo-reset')->assertFailed();
});

it('hides settings from demo visitors', function () {
    config(['demo.enabled' => true]);

    expect(Settings::canAccess())->toBeFalse();
});
