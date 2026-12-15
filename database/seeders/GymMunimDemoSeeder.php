<?php

namespace Database\Seeders;

use App\Contracts\SettingsRepository;
use App\Models\Attendance;
use App\Models\Enquiry;
use App\Models\Expense;
use App\Models\FollowUp;
use App\Models\Member;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Nnjeim\World\Actions\SeedAction;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Sample data for the public live demo: an imaginary gym in Pune.
 * All people and phone numbers are made up.
 */
class GymMunimDemoSeeder extends Seeder
{
    private const FIRST_NAMES = [
        'male' => ['Aarav', 'Rohan', 'Vikram', 'Aditya', 'Karan', 'Rahul', 'Siddharth', 'Imran', 'Harpreet', 'Nikhil', 'Sandeep', 'Arjun', 'Yash', 'Manish', 'Joseph'],
        'female' => ['Priya', 'Ananya', 'Sneha', 'Pooja', 'Neha', 'Kavya', 'Ayesha', 'Simran', 'Meera', 'Ritika', 'Divya', 'Shruti', 'Aishwarya', 'Farah', 'Lakshmi'],
    ];

    private const SURNAMES = ['Sharma', 'Patil', 'Deshmukh', 'Verma', 'Iyer', 'Nair', 'Reddy', 'Khan', 'Singh', 'Gupta', 'Joshi', 'Kulkarni', 'Mehta', 'Das', 'Fernandes'];

    private const AREAS = ['Kothrud', 'Baner', 'Aundh', 'Wakad', 'Hadapsar', 'Viman Nagar', 'Kharadi', 'Shivajinagar'];

    public function run(): void
    {
        $this->call(SeedAction::class);
        $this->writeSettings();
        $this->call(ShieldSeeder::class);
        Artisan::call('shield:generate', ['--all' => true, '--panel' => 'admin', '--ignore-existing-policies' => true, '--no-interaction' => true]);

        $owner = $this->staff('Suresh Patil', 'owner@gymmunim.test', 'male');
        $owner->assignRole('super_admin');
        $this->staff('Demo Visitor', config('demo.email'), 'other')->assignRole($this->demoRole());
        $this->staff('Pooja Kulkarni', 'frontdesk@gymmunim.test', 'female');

        [$services, $plans] = $this->catalogue();

        foreach (range(1, 200) as $i) {
            Member::factory()->create($this->person() + [
                'code' => sprintf('GM%03d', $i),
                'health_issue' => null,
                'created_at' => fake()->dateTimeBetween('-12 months'),
            ]);
        }

        foreach (range(1, 25) as $i) {
            $enquiry = Enquiry::factory()->create($this->person() + [
                'user_id' => $owner->id,
                'interested_in' => $services->random(2)->pluck('name')->all(),
                'date' => fake()->dateTimeBetween('-2 months')->format('Y-m-d'),
            ]);

            FollowUp::factory()->create([
                'enquiry_id' => $enquiry->id,
                'user_id' => $owner->id,
                'method' => fake()->randomElement(['call', 'whatsapp', 'in_person']),
                'outcome' => fake()->randomElement(['Asked for the quarterly offer', 'Will visit on Saturday', 'Wants a morning batch', 'Call back after salary day']),
            ]);
        }

        $this->expenses();

        // Reuses the upstream subscription, invoice and payment history generator.
        $this->call(DashboardDemoSeeder::class);
        $this->attendance($owner);

        // Keep the Members page in step with the dashboard's active member count.
        Member::query()->update(['status' => 'inactive']);
        Member::query()
            ->whereHas('subscriptions', fn ($query) => $query->whereIn('status', ['ongoing', 'expiring']))
            ->update(['status' => 'active']);
    }

    /** A month of check-ins with morning and evening rush hours, never in the future. */
    private function attendance(User $recordedBy): void
    {
        $now = now('Asia/Kolkata');
        $memberships = Subscription::query()->whereIn('status', ['ongoing', 'expiring'])->get();

        foreach (range(0, 29) as $daysAgo) {
            $day = $now->copy()->subDays($daysAgo)->startOfDay();
            $turnout = $day->isSunday() ? 15 : fake()->numberBetween(35, 55);

            foreach ($memberships->random((int) round($memberships->count() * $turnout / 100)) as $subscription) {
                $hour = fake()->randomElement([6, 6, 7, 7, 7, 8, 8, 9, 10, 12, 16, 17, 18, 18, 19, 19, 19, 20, 21]);
                $at = $day->copy()->setTime($hour, fake()->numberBetween(0, 59));

                if ($at->isAfter($now) || $at->toDateString() < $subscription->start_date->toDateString()) {
                    continue;
                }

                Attendance::query()->firstOrCreate(
                    ['member_id' => $subscription->member_id, 'visited_on' => $day->toDateString()],
                    [
                        'subscription_id' => $subscription->id,
                        'checked_in_by_id' => $recordedBy->id,
                        'checked_in_at' => $at->utc(),
                    ],
                );
            }
        }
    }

    private function writeSettings(): void
    {
        $repository = app(SettingsRepository::class);
        $settings = $repository->get();

        $settings['general'] = array_merge($settings['general'] ?? [], [
            'gym_name' => 'Iron Temple Fitness (Demo)',
            'gym_email' => 'hello@gymmunim.test',
            'gym_contact' => '+91-9000000000',
            'address' => 'Kothrud, Pune',
            'country' => 'India',
            'state' => 'Maharashtra',
            'city' => 'Pune',
            'zip' => '411038',
            'currency' => 'INR',
            'timezone' => 'Asia/Kolkata',
            'financial_year_start' => now()->month >= 4 ? now()->year.'-04-01' : (now()->year - 1).'-04-01',
            'financial_year_end' => now()->month >= 4 ? (now()->year + 1).'-03-31' : now()->year.'-03-31',
        ]);
        $settings['invoice'] = ['prefix' => 'INV', 'last_number' => 0, 'name_type' => $settings['invoice']['name_type'] ?? ''];
        $settings['member'] = ['prefix' => 'GM', 'last_number' => 200];
        $settings['charges']['taxes'] = 18;
        $settings['notifications']['email']['enabled'] = false;

        $repository->put($settings);
    }

    private function staff(string $name, string $email, string $gender): User
    {
        return User::factory()->create([
            'name' => $name,
            'email' => $email,
            'gender' => $gender,
            'contact' => $this->phone(),
            'emergency_contact' => $this->phone(),
            // Nobody signs in with a password on the demo; visitors use the demo button.
            'password' => Hash::make(Str::random(40)),
        ]);
    }

    /** Can look around and add or edit day-to-day records, but not delete or manage staff. */
    private function demoRole(): Role
    {
        $role = Role::findOrCreate('demo', 'web');
        $editable = ['Member', 'Enquiry', 'FollowUp', 'Subscription', 'Invoice', 'Attendance', 'Expense', 'Plan', 'Service'];

        $role->syncPermissions(Permission::query()->pluck('name')->filter(function (string $name) use ($editable): bool {
            [$action, $subject] = array_pad(explode(':', $name, 2), 2, '');

            if (in_array($subject, ['Role', 'Settings'], true)) {
                return false;
            }

            return str_starts_with($action, 'View')
                || (in_array($action, ['Create', 'Update'], true) && in_array($subject, $editable, true));
        })->values()->all());

        return $role;
    }

    /** @return array<string, mixed> */
    private function person(): array
    {
        $gender = fake()->randomElement(['male', 'male', 'male', 'female', 'female']);
        $first = fake()->randomElement(self::FIRST_NAMES[$gender]);
        $last = fake()->randomElement(self::SURNAMES);
        $area = fake()->randomElement(self::AREAS);

        return [
            'name' => "$first $last",
            'email' => strtolower("$first.$last").fake()->unique()->numberBetween(1, 9999).'@example.com',
            'gender' => $gender,
            'contact' => $this->phone(),
            'country' => 'India',
            'state' => 'Maharashtra',
            'city' => 'Pune',
            'pincode' => '411'.fake()->numerify('0##'),
            'address' => fake()->numberBetween(1, 120).", $area, Pune",
        ];
    }

    private function phone(): string
    {
        return '+91-90000'.fake()->numerify('#####');
    }

    /** @return array{Collection<int, Service>, Collection<int, Plan>} */
    private function catalogue(): array
    {
        $services = collect([
            'Gym Floor' => 'Strength and cardio access',
            'Personal Training' => 'One-to-one coaching',
            'CrossFit' => 'High intensity batches',
            'Zumba' => 'Dance fitness classes',
            'Yoga' => 'Morning yoga batches',
        ])->map(fn (string $description, string $name) => Service::create(compact('name', 'description')))->values();

        $plans = collect([
            ['Monthly', 'Gym Floor', 30, 1500],
            ['Quarterly', 'Gym Floor', 90, 4000],
            ['Half Yearly', 'Gym Floor', 180, 7000],
            ['Annual', 'Gym Floor', 365, 12000],
            ['Personal Training Monthly', 'Personal Training', 30, 6000],
            ['Personal Training Quarterly', 'Personal Training', 90, 16000],
            ['CrossFit Monthly', 'CrossFit', 30, 2500],
            ['Zumba Monthly', 'Zumba', 30, 1800],
            ['Yoga Monthly', 'Yoga', 30, 1200],
            ['Student Quarterly', 'Gym Floor', 90, 3200],
        ])->map(fn (array $plan, int $i) => Plan::create([
            'name' => $plan[0],
            'service_id' => $services->firstWhere('name', $plan[1])->id,
            'code' => sprintf('PLN%03d', $i + 1),
            'description' => "{$plan[0]} membership",
            'days' => $plan[2],
            'amount' => $plan[3],
            'status' => 'active',
        ]));

        return [$services, $plans];
    }

    private function expenses(): void
    {
        $items = [
            ['Shop rent', 45000, 'Sai Properties', 'rent'],
            ['Electricity bill', 8500, 'MSEDCL', 'utilities'],
            ['Trainer salary', 18000, null, 'payroll'],
            ['Housekeeping salary', 9000, null, 'payroll'],
            ['Equipment servicing', 3500, 'Pune Fitness Services', 'maintenance'],
            ['Drinking water cans', 1200, 'Aqua Supply', 'supplies'],
            ['Instagram promotion', 2500, null, 'marketing'],
            ['Internet bill', 999, null, 'utilities'],
        ];

        foreach (range(1, 150) as $i) {
            [$name, $amount, $vendor, $category] = fake()->randomElement($items);

            Expense::factory()->create(['name' => $name, 'amount' => $amount, 'vendor' => $vendor, 'category' => $category, 'notes' => null]);
        }
    }
}
