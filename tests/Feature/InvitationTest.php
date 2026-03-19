<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private User $superAdmin;
    private User $admin;
    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name'  => 'Test Company',
            'email' => 'company@test.com',
        ]);

        $this->superAdmin = User::factory()->create([
            'role'       => Role::SuperAdmin,
            'company_id' => null,
        ]);

        $this->admin = User::factory()->create([
            'role'       => Role::Admin,
            'company_id' => $this->company->id,
        ]);

        $this->member = User::factory()->create([
            'role'       => Role::Member,
            'company_id' => $this->company->id,
        ]);
    }

    // ── SuperAdmin Invitation Tests ──

    #[Test]
    public function super_admin_can_view_invitation_form(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('invitation.create'));

        $response->assertOk();
    }

    #[Test]
    public function super_admin_can_invite_admin_to_company(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('invitation.store'), [
                'name'       => 'New Admin',
                'email'      => 'newadmin@test.com',
                'role'       => Role::Admin->value,
                'company_id' => $this->company->id,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('invitations', [
            'email'      => 'newadmin@test.com',
            'role'       => 'admin',
            'company_id' => $this->company->id,
            'accepted'   => false,
        ]);
    }

    #[Test]
    public function super_admin_cannot_invite_member_directly(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('invitation.store'), [
                'name'       => 'New Member',
                'email'      => 'newmember@test.com',
                'role'       => Role::Member->value,
                'company_id' => $this->company->id,
            ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseEmpty('invitations');
    }

    // ── Admin Invitation Tests ──

    #[Test]
    public function admin_can_view_invitation_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('invitation.create'));

        $response->assertOk();
    }

    #[Test]
    public function admin_can_invite_member_to_own_company(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('invitation.store'), [
                'name'  => 'New Member',
                'email' => 'newmember@test.com',
                'role'  => Role::Member->value,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('invitations', [
            'email'      => 'newmember@test.com',
            'role'       => 'member',
            'company_id' => $this->company->id,
        ]);
    }

    #[Test]
    public function admin_can_invite_sales_to_own_company(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('invitation.store'), [
                'name'  => 'New Sales',
                'email' => 'newsales@test.com',
                'role'  => Role::Sales->value,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('invitations', [
            'email' => 'newsales@test.com',
            'role'  => 'sales',
        ]);
    }

    #[Test]
    public function admin_can_invite_manager_to_own_company(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('invitation.store'), [
                'name'  => 'New Manager',
                'email' => 'newmanager@test.com',
                'role'  => Role::Manager->value,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('invitations', [
            'email' => 'newmanager@test.com',
            'role'  => 'manager',
        ]);
    }

    #[Test]
    public function admin_cannot_invite_admin(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('invitation.store'), [
                'name'  => 'Another Admin',
                'email' => 'anotheradmin@test.com',
                'role'  => Role::Admin->value,
            ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseEmpty('invitations');
    }

    // ── Member Cannot Invite ──

    #[Test]
    public function member_cannot_access_invitation_form(): void
    {
        $response = $this->actingAs($this->member)
            ->get(route('invitation.create'));

        $response->assertStatus(403);
    }

    #[Test]
    public function member_cannot_send_invitation(): void
    {
        $response = $this->actingAs($this->member)
            ->post(route('invitation.store'), [
                'name'  => 'Someone',
                'email' => 'someone@test.com',
                'role'  => Role::Member->value,
            ]);

        $response->assertStatus(403);
    }

    // ── Invitation Accept & Registration ──

    #[Test]
    public function invited_user_can_view_accept_page(): void
    {
        $invitation = Invitation::create([
            'name'       => 'Invited User',
            'email'      => 'invited@test.com',
            'role'       => 'member',
            'company_id' => $this->company->id,
            'invited_by' => $this->admin->id,
            'token'      => 'test-token-123',
        ]);

        $response = $this->get(route('invitation.accept', 'test-token-123'));
        $response->assertOk();
    }

    #[Test]
    public function invited_user_can_register_via_invitation(): void
    {
        $invitation = Invitation::create([
            'name'       => 'Invited User',
            'email'      => 'invited@test.com',
            'role'       => 'member',
            'company_id' => $this->company->id,
            'invited_by' => $this->admin->id,
            'token'      => 'register-token-456',
        ]);

        $response = $this->post(route('invitation.register', 'register-token-456'), [
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email'      => 'invited@test.com',
            'role'       => 'member',
            'company_id' => $this->company->id,
        ]);

        $this->assertDatabaseHas('invitations', [
            'token'    => 'register-token-456',
            'accepted' => true,
        ]);

        $this->assertAuthenticated();
    }

    #[Test]
    public function accepted_invitation_cannot_be_reused(): void
    {
        $invitation = Invitation::create([
            'name'       => 'Invited User',
            'email'      => 'invited@test.com',
            'role'       => 'member',
            'company_id' => $this->company->id,
            'invited_by' => $this->admin->id,
            'token'      => 'used-token-789',
            'accepted'   => true,
        ]);

        $response = $this->get(route('invitation.accept', 'used-token-789'));
        $response->assertStatus(404);
    }

    #[Test]
    public function invalid_token_returns_404(): void
    {
        $response = $this->get(route('invitation.accept', 'nonexistent-token'));
        $response->assertStatus(404);
    }

    // ── Duplicate Email Validation ──

    #[Test]
    public function cannot_invite_existing_user_email(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('invitation.store'), [
                'name'  => 'Duplicate',
                'email' => $this->member->email, // already exists
                'role'  => Role::Member->value,
            ]);

        $response->assertSessionHasErrors('email');
    }

    // ── Company Creation by SuperAdmin ──

    #[Test]
    public function super_admin_can_create_company(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('companies.store'), [
                'name'  => 'New Company',
                'email' => 'newcompany@test.com',
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('companies', [
            'name'  => 'New Company',
            'email' => 'newcompany@test.com',
        ]);
    }

    #[Test]
    public function admin_cannot_create_company(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('companies.store'), [
                'name'  => 'Sneaky Company',
                'email' => 'sneaky@test.com',
            ]);

        $response->assertStatus(403);
    }

    #[Test]
    public function member_cannot_create_company(): void
    {
        $response = $this->actingAs($this->member)
            ->post(route('companies.store'), [
                'name'  => 'Sneaky Company',
                'email' => 'sneaky@test.com',
            ]);

        $response->assertStatus(403);
    }
}
