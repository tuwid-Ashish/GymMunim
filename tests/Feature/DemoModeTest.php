<?php

use App\Filament\Pages\Settings;
use App\Http\Controllers\ContactRequestController;
use Illuminate\Support\Facades\Route;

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

it('saves a call request to the leads file and defuses formulas', function () {
    config(['demo.leads_path' => $path = storage_path('framework/testing/leads.csv')]);
    @unlink($path);
    Route::post('/contact-test', ContactRequestController::class)->middleware('web');
    Route::get('/contact-done', fn () => '')->name('site.contact');
    Route::getRoutes()->refreshNameLookups();

    $this->post('/contact-test', ['name' => '=HYPERLINK("x")', 'gym' => 'Iron House', 'phone' => '9000000000', 'city' => 'Pune', 'members' => 'Under 100'])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect(file_get_contents($path))->toContain('Iron House')->toContain("'=HYPERLINK");
    unlink($path);
});
