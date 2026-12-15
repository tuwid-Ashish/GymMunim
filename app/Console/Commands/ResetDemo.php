<?php

namespace App\Console\Commands;

use Database\Seeders\GymMunimDemoSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('gymmunim:demo-reset')]
#[Description('Erase all data and load fresh demo data (demo installations only)')]
class ResetDemo extends Command
{
    public function handle(): int
    {
        if (! config('demo.enabled')) {
            $this->error('Refusing to run: DEMO_MODE is not enabled, so this may be a real gym database.');

            return self::FAILURE;
        }

        foreach (['public', 'local'] as $disk) {
            foreach (Storage::disk($disk)->directories() as $directory) {
                Storage::disk($disk)->deleteDirectory($directory);
            }
        }

        $this->call('migrate:fresh', ['--force' => true]);
        $this->call('db:seed', ['--class' => GymMunimDemoSeeder::class, '--force' => true]);
        $this->call('cache:clear');

        return self::SUCCESS;
    }
}
