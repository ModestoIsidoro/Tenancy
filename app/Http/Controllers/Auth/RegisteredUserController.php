<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {

        $invitationEmail = null;
        if (request('token')) {
            $invitation = Invitation::where('token', request('token'))
                ->whereNull('accepted_at')
                ->firstOrFail();

            $invitationEmail = $invitation->email;
        }

        return view('auth.register', compact('invitationEmail'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'subdomain' => ['sometimes', 'string', 'alpha_dash', 'max:63', 'unique:tenants,subdomain'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = $request->email;

        $subdomain = $request->subdomain;

        if ($request->token) {
            $invitation = Invitation::with('tenant')->where('token', $request->token)
                ->whereNull('accepted_at')
                ->first();

            if (! $invitation) {
                return redirect()->back()->withInput()->withErrors(['email' => 'The email does not match the invitation.']);
            }

            $email = $invitation->email;
            $subdomain = $invitation->tenant->subdomain;

        }

        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make($request->password),
        ]);

        if ($invitation) {
            $invitation->update(['accepted_at' => now()]);
            $invitation->tenant->users()->attach($user->id);
            $user->update(['current_tenant_id' => $invitation->tenant_id]);
        } else {
            $tenant = Tenant::create([
                'name' => $request->subdomain.'\'s Tenant',
                'subdomain' => $request->subdomain,
            ]);
            $tenant->users()->attach($user->id, ['is_owner' => true]);
            $user->update(['current_tenant_id' => $tenant->id]);
        }

        event(new Registered($user));

        Auth::login($user);

        $tenantDomain = str_replace('://', '://'.$subdomain.'.', config('app.url'));

        return redirect($tenantDomain);
    }
}
