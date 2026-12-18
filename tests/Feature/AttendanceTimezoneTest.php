<?php

use App\Contracts\SettingsRepository;
use App\Enums\Status;
use App\Filament\Resources\Attendances\Pages\ListAttendances;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Subscription;
use App\Models\User;
use App\Support\AppConfig;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('checks a member in at the desk when the gym runs on India time', function (): void {
    $user = User::factory()->create();
    $user->assignRole(Role::findOrCreate('super_admin', 'web'));
    $this->actingAs($user);
    $this->mock(SettingsRepository::class, fn ($mock) => $mock
        ->shouldIgnoreMissing()
        ->shouldReceive('get')->andReturn(['general' => ['timezone' => 'Asia/Kolkata']]));
    $this->travelTo(Carbon::parse('2026-09-29 10:20:00', 'UTC'));

    $member = Member::factory()->create(['status' => Status::Active]);
    Subscription::factory()->for($member)->create([
        'start_date' => '2026-09-01',
        'end_date' => '2026-09-30',
        'status' => Status::Ongoing,
    ]);

    Livewire::test(ListAttendances::class)
        ->callAction('check_in', ['member_id' => $member->id])
        ->assertHasNoActionErrors()
        ->assertDispatched('gym-checked-in');

    $visit = Attendance::query()->whereBelongsTo($member)->firstOrFail();

    expect($visit->checked_in_at->utc()->format('H:i'))->toBe('10:20')
        ->and($visit->checked_in_at->timezone(AppConfig::timezone())->format('H:i'))->toBe('15:50')
        ->and($visit->visited_on->toDateString())->toBe('2026-09-29');
});
