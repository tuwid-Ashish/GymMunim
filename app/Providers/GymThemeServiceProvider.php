<?php

namespace App\Providers;

use App\Filament\Resources;
use BladeUI\Icons\Factory;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

/**
 * The gym look of the admin panel: icons, section banners and check-in animation.
 */
class GymThemeServiceProvider extends ServiceProvider
{
    /** @var array<string, array<int, class-string>> */
    private const SECTIONS = [
        'members' => [Resources\Members\Pages\ListMembers::class],
        'attendance' => [Resources\Attendances\Pages\ListAttendances::class],
        'plans' => [Resources\Plans\Pages\ListPlans::class],
        'services' => [Resources\Services\Pages\ListServices::class],
        'subscriptions' => [Resources\Subscriptions\Pages\ListSubscriptions::class],
        'invoices' => [Resources\Invoices\Pages\ListInvoices::class],
        'expenses' => [Resources\Expenses\Pages\ListExpenses::class],
        'enquiries' => [Resources\Enquiries\Pages\ListEnquiries::class],
        'follow-ups' => [Resources\FollowUps\Pages\ListFollowUps::class],
        'communication' => [
            Resources\CommunicationTemplates\Pages\ListCommunicationTemplates::class,
            Resources\CommunicationDeliveries\Pages\ListCommunicationDeliveries::class,
        ],
        'staff' => [
            Resources\Users\Pages\ListUsers::class,
            Resources\StaffLeaves\Pages\ListStaffLeaves::class,
        ],
    ];

    public function register(): void
    {
        $this->callAfterResolving(Factory::class, function (Factory $factory): void {
            $factory->add('gym', ['path' => resource_path('svg/gym'), 'prefix' => 'gym']);
        });
    }

    public function boot(): void
    {
        // Set by the menu switch in the browser, so it is not encrypted.
        EncryptCookies::except('gym_nav');

        FilamentView::registerRenderHook(
            PanelsRenderHook::USER_MENU_BEFORE,
            fn (): View => view('filament.gym.nav-switch'),
        );

        foreach (self::SECTIONS as $section => $pages) {
            FilamentView::registerRenderHook(
                PanelsRenderHook::PAGE_HEADER_WIDGETS_BEFORE,
                fn (): View => view('filament.gym.banner', ['section' => $section]),
                scopes: $pages,
            );
        }

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): HtmlString => new HtmlString('<link rel="preconnect" href="https://fonts.bunny.net"><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): View => view('filament.gym.checkin-burst'),
        );

        // Lottie animations in empty states.
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): HtmlString => new HtmlString(Blade::render("@vite('resources/js/lottie.js')")),
        );
    }
}
