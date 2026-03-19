<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();

        // SuperAdmin invites Admins to (new) companies
        if ($user->isSuperAdmin()) {
            $companies = Company::all();
            $roles     = [Role::Admin];
            return view('invitations.create', compact('companies', 'roles', 'user'));
        }

        // Admin invites Members/Sales/Manager to their own company
        if ($user->isAdmin()) {
            $roles = Role::invitableByAdmin();
            return view('invitations.create', compact('roles', 'user'));
        }

        abort(403);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $allowedRoles = [Role::Admin->value];
        } elseif ($user->isAdmin()) {
            $allowedRoles = array_map(fn($r) => $r->value, Role::invitableByAdmin());
        } else {
            abort(403);
        }

        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:users,email', 'unique:invitations,email'],
            'role'       => ['required', Rule::in($allowedRoles)],
            'company_id' => [
                Rule::requiredIf($user->isSuperAdmin()),
                'nullable',
                'exists:companies,id',
            ],
        ]);

        $invitation = Invitation::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'company_id' => $user->isSuperAdmin() ? $request->company_id : $user->company_id,
            'invited_by' => $user->id,
            'token'      => Str::random(64),
        ]);

        // In production: send email with invitation link
        // Mail::to($invitation->email)->send(new InvitationMail($invitation));

        return redirect()->route('dashboard')
            ->with('success', "Invitation sent to {$request->email}");
    }

    /**
     * Accept invitation — creates user account
     */
    public function accept(string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->where('accepted', false)
            ->firstOrFail();

        return view('invitations.accept', compact('invitation'));
    }

    public function register(Request $request, string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->where('accepted', false)
            ->firstOrFail();

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name'       => $invitation->name,
            'email'      => $invitation->email,
            'password'   => $request->password,
            'role'       => $invitation->role,
            'company_id' => $invitation->company_id,
        ]);

        $invitation->update(['accepted' => true]);

        auth()->login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Welcome! Your account has been created.');
    }

    /**
     * SuperAdmin: Create a new company
     */
    public function createCompany(Request $request)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:companies,email'],
        ]);

        Company::create($request->only('name', 'email'));

        return redirect()->route('dashboard')
            ->with('success', 'Company created successfully!');
    }
}