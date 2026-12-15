<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * One-click sign in to the restricted demo account. Routed only when DEMO_MODE is on.
 */
class DemoLoginController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        abort_unless((bool) config('demo.enabled'), 404);

        $user = User::query()->where('email', config('demo.email'))->first();
        abort_if($user === null, 503, 'The demo is being refreshed. Please try again in a minute.');

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }
}
