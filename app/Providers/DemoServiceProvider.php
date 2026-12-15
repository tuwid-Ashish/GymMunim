<?php

namespace App\Providers;

use Filament\Actions\ImportAction;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\ServiceProvider;

/**
 * Restrictions that apply only to the public live demo.
 */
class DemoServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (! config('demo.enabled')) {
            return;
        }

        // Visitors must never send real messages or put files on the server.
        config(['mail.default' => 'log']);
        FileUpload::configureUsing(fn (FileUpload $upload) => $upload->disabled());
        ImportAction::configureUsing(fn (ImportAction $action) => $action->hidden());
    }
}
