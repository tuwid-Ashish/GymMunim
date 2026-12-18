<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Settings;
use App\Filament\Resources\Attendances\AttendanceResource;
use App\Filament\Resources\CommunicationDeliveries\CommunicationDeliveryResource;
use App\Filament\Resources\CommunicationTemplates\CommunicationTemplateResource;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Expenses\ExpenseResource;
use App\Filament\Resources\FollowUps\FollowUpResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\Plans\PlanResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\StaffLeaves\StaffLeaveResource;
use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Filament\Resources\Users\UserResource;
use App\Http\Middleware\RedirectToWorkspaceSetup;
use App\Http\Middleware\SetAppLocale;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use BezhanSalleh\FilamentShield\Resources\Roles\RoleResource;
use Filament\Auth\Pages\Login;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Auth\Pages\PasswordReset\ResetPassword;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Livewire\Livewire;

/**
 * Filament panel provider for the main admin panel.
 */
class AdminPanelProvider extends PanelProvider
{
    /**
     * Configure the panel.
     */
    public function panel(Panel $panel): Panel
    {
        $panel = $this->basePanel($panel);

        if (config('demo.enabled')) {
            $panel->passwordReset(null, null);
        }

        return $panel
            ->navigation(fn (NavigationBuilder $builder) => $this->buildNavigation($builder));
    }

    /**
     * Configure the base panel options.
     */
    public function basePanel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('/')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->passwordReset()
            ->brandName('GymMunim')
            ->brandLogo(fn (): string|HtmlString => $this->isAuthenticationPage()
                ? new HtmlString(view('filament.auth.logo')->render())
                : '/images/logo-app.svg')
            ->brandLogoHeight(fn (): string => $this->isAuthenticationPage() ? '3rem' : '2.5rem')
            ->favicon('/images/favicon-app.svg')
            ->unsavedChangesAlerts()
            ->colors($this->colors())
            ->darkMode(isForced: true)
            ->defaultThemeMode(ThemeMode::Dark)
            // Each browser remembers whether it wants the menu at the side or on top.
            ->topNavigation(fn (): bool => request()->cookie('gym_nav') === 'top')
            ->sidebarWidth('13.5rem')
            ->font('Inter')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
                Settings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
            ->plugins([FilamentShieldPlugin::make()
                ->navigationIcon(fn (): null => null)
                ->activeNavigationIcon(fn (): null => null)])
            ->middleware([
                SetAppLocale::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                RedirectToWorkspaceSetup::class,
            ])
            ->databaseNotifications()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): HtmlString => new HtmlString('<p class="text-center text-sm text-gray-500">A product of <a href="https://zarexa.tech" target="_blank" rel="noopener" class="font-medium text-primary-400">Zarexa</a></p>'),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                fn (): HtmlString => new HtmlString(config('demo.enabled') ? '' :
                    Blade::render('@livewire(\\App\\Filament\\Livewire\\LocaleSwitcher::class, [], key(\'locale-switcher\'))')
                ),
            );
    }

    private function isAuthenticationPage(): bool
    {
        // The active component also identifies the auth page during Livewire updates.
        $page = Livewire::current();

        return $page instanceof Login || $page instanceof RequestPasswordReset || $page instanceof ResetPassword;
    }

    /**
     * Build grouped navigation for the admin panel.
     */
    protected function buildNavigation(NavigationBuilder $builder): NavigationBuilder
    {
        $administration = [
            ...$this->withIcon(Settings::canAccess() ? Settings::getNavigationItems() : [], 'gym-settings'),
            ...$this->withIcon(UserResource::getNavigationItems(), 'gym-staff'),
            ...$this->withIcon(StaffLeaveResource::getNavigationItems(), 'gym-leaves'),
            ...$this->withIcon(RoleResource::getNavigationItems(), 'gym-roles'),
        ];

        $sales = [
            ...$this->withIcon(EnquiryResource::getNavigationItems(), 'gym-enquiries'),
            ...$this->withIcon(FollowUpResource::getNavigationItems(), 'gym-follow-ups'),
        ];

        $billing = [
            ...$this->withIcon(InvoiceResource::getNavigationItems(), 'gym-invoices'),
            ...$this->withIcon(ExpenseResource::getNavigationItems(), 'gym-expenses'),
        ];

        $communication = [
            ...$this->withIcon(CommunicationTemplateResource::getNavigationItems(), 'gym-templates'),
            ...$this->withIcon(CommunicationDeliveryResource::getNavigationItems(), 'gym-deliveries'),
        ];

        $memberships = [
            ...$this->withIcon(MemberResource::getNavigationItems(), 'gym-members'),
            ...$this->withIcon(PlanResource::getNavigationItems(), 'gym-plans'),
            ...$this->withIcon(ServiceResource::getNavigationItems(), 'gym-services'),
            ...$this->withIcon(SubscriptionResource::getNavigationItems(), 'gym-subscriptions'),
        ];

        return $builder
            ->groups([
                NavigationGroup::make(__('app.navigation.groups.sales'))
                    ->items($sales)
                    ->collapsed(false),

                NavigationGroup::make(__('app.navigation.groups.memberships'))
                    ->items($memberships)
                    ->collapsed(false),

                NavigationGroup::make(__('app.navigation.groups.billing'))
                    ->items($billing)
                    ->collapsed(false),

                NavigationGroup::make(__('app.navigation.groups.communication'))
                    ->items($communication)
                    ->collapsed(false),

                NavigationGroup::make(__('app.navigation.groups.administration'))
                    ->items($administration)
                    ->collapsed(false),
            ])
            ->items(
                [
                    NavigationItem::make(__('app.navigation.dashboard'))
                        ->icon('gym-dashboard')
                        ->url(fn () => Dashboard::getUrl())
                        ->activeWhen(fn () => request()->routeIs('filament.admin.pages.dashboard')),
                    ...$this->withIcon(AttendanceResource::getNavigationItems(), 'gym-attendance'),
                ]
            );
    }

    /**
     * @param  array<NavigationItem>  $items
     * @return array<NavigationItem>
     */
    private function withIcon(array $items, string $icon): array
    {
        return array_map(
            fn (NavigationItem $item): NavigationItem => $item->icon($icon)->activeIcon($icon),
            $items,
        );
    }

    /**
     * Panel color palette.
     *
     * @return array<string, mixed>
     */
    protected function colors(): array
    {
        return [
            // Parrot green on black, with coral kept for dues and expiry.
            'primary' => [
                50 => '#f9ffe5', 100 => '#f1ffc6', 200 => '#e5ff94', 300 => '#d5fb5c', 400 => '#c9f73f',
                500 => '#c1f429', 600 => '#aee012', 700 => '#7fa80f', 800 => '#5d7a0f', 900 => '#4b6212', 950 => '#283804',
            ],
            'danger' => Color::hex('#ff6d6d'),
            'gray' => [
                50 => '#fafafa', 100 => '#f4f4f4', 200 => '#e5e5e5', 300 => '#d0d0d0', 400 => '#a3a3a3',
                500 => '#7a7a7a', 600 => '#555555', 700 => '#333333', 800 => '#222222', 900 => '#151515', 950 => '#0a0a0a',
            ],
            'info' => Color::Violet,
            'success' => Color::Emerald,
            'warning' => Color::Amber,
        ];
    }
}
