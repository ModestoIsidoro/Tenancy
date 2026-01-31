<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmailInvitation;
use App\Models\Invitation;
use App\Notifications\SendInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class UserController extends Controller
{
    public function index()
    {
        $invitations = Invitation::where('tenant_id', auth()->user()->current_tenant_id)->get();

        return view('users.index', compact('invitations'));
    }

    public function store(Request $request)
    {
        // Logic to store invitation

        $request->validate([
            'email' => 'required|email|unique:invitations,email',
        ]);

        $invitation = Invitation::create([
            'tenant_id' => auth()->user()->current_tenant_id,
            'email' => $request->email,
            'token' => bin2hex(random_bytes(32)),
        ]);

        // Notification::route('mail', $request->email)
        //     ->notify(new SendInvitationNotification($invitation));

        SendEmailInvitation::dispatch($invitation)->delay(5);

        return redirect()->back()->with('message', 'Invitation sent!');

    }

    public function acceptInvitation($token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        if (auth()->check()) {

            // Only the invited email can accept the invitation
            // if (auth()->user()->email !== $invitation->email) {
            //     return redirect(route('login'))->with('error', 'This invitation is not for your email. Please login with the correct email to accept the invitation.');
            // } else {

            $invitation->update(['accepted_at' => now()]);

            auth()->user()->tenants()->attach($invitation->tenant_id);

            auth()->user()->update(['current_tenant_id' => $invitation->tenant_id]);

            $tenantDomain = str_replace('://', '://'.$invitation->tenant->subdomain.'.', config('app.url'));

            return redirect($tenantDomain)->with('message', 'Invitation accepted! You have been added to the team.');
            // }
            // Assign a user

        } else {
            // Redirect to register
            return redirect(route('register', ['token' => $invitation->token]));


        }
    }
}
