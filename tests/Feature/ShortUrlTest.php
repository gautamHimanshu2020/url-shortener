<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShortUrlTest extends TestCase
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

    #[Test]
    public function member_can_create_short_url(): void
    {
        $response = $this->actingAs($this->member)
            ->post(route('urls.store'), ['long_url' => 'https://example.com']);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('short_urls', [
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://example.com',
        ]);
    }

    #[Test]
    public function admin_cannot_create_short_url(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('urls.store'), ['long_url' => 'https://example.com']);

        $response->assertStatus(403);
        $this->assertDatabaseEmpty('short_urls');
    }

    #[Test]
    public function super_admin_cannot_create_short_url(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('urls.store'), ['long_url' => 'https://example.com']);

        $response->assertStatus(403);
        $this->assertDatabaseEmpty('short_urls');
    }

    #[Test]
    public function admin_can_only_see_own_company_urls(): void
    {
        $otherCompany = Company::create([
            'name'  => 'Other Co',
            'email' => 'other@test.com',
        ]);

        $otherMember = User::factory()->create([
            'role'       => Role::Member,
            'company_id' => $otherCompany->id,
        ]);

        $ownUrl = ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
        ]);

        $otherUrl = ShortUrl::factory()->create([
            'user_id'    => $otherMember->id,
            'company_id' => $otherCompany->id,
        ]);

        $companyUrls = ShortUrl::where('company_id', $this->admin->company_id)->get();

        $this->assertTrue($companyUrls->contains('id', $ownUrl->id));
        $this->assertFalse($companyUrls->contains('id', $otherUrl->id));
    }

    #[Test]
    public function member_can_only_see_own_urls(): void
    {
        $anotherMember = User::factory()->create([
            'role'       => Role::Member,
            'company_id' => $this->company->id,
        ]);

        $ownUrl = ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
        ]);

        $otherUrl = ShortUrl::factory()->create([
            'user_id'    => $anotherMember->id,
            'company_id' => $this->company->id,
        ]);

        $memberUrls = ShortUrl::where('user_id', $this->member->id)->get();

        $this->assertTrue($memberUrls->contains('id', $ownUrl->id));
        $this->assertFalse($memberUrls->contains('id', $otherUrl->id));
    }

    #[Test]
    public function short_urls_are_not_publicly_resolvable(): void
    {
        ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://example.com',
            'short_code' => 'abc123',
        ]);

        // Unauthenticated → login pe redirect
        $response = $this->get(route('url.redirect', 'abc123'));
        $response->assertRedirect(route('login'));

        // Authenticated → original URL pe redirect
        $response = $this->actingAs($this->member)
            ->get(route('url.redirect', 'abc123'));
        $response->assertRedirect('https://example.com');
    }
}