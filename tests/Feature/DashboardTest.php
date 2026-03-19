<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private Company $otherCompany;
    private User $superAdmin;
    private User $admin;
    private User $member;
    private User $sales;
    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name'  => 'Test Company',
            'email' => 'company@test.com',
        ]);

        $this->otherCompany = Company::create([
            'name'  => 'Other Company',
            'email' => 'other@test.com',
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

        $this->sales = User::factory()->create([
            'role'       => Role::Sales,
            'company_id' => $this->company->id,
        ]);

        $this->manager = User::factory()->create([
            'role'       => Role::Manager,
            'company_id' => $this->company->id,
        ]);
    }

    // ── Dashboard Access ──

    #[Test]
    public function guests_cannot_access_dashboard(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function super_admin_sees_super_admin_dashboard(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.super-admin');
    }

    #[Test]
    public function admin_sees_admin_dashboard(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.admin');
    }

    #[Test]
    public function member_sees_member_dashboard(): void
    {
        $response = $this->actingAs($this->member)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.member');
    }

    #[Test]
    public function sales_sees_member_dashboard(): void
    {
        $response = $this->actingAs($this->sales)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.member');
    }

    #[Test]
    public function manager_sees_member_dashboard(): void
    {
        $response = $this->actingAs($this->manager)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.member');
    }

    // ── Role-Based URL Creation ──

    #[Test]
    public function sales_can_create_short_url(): void
    {
        $response = $this->actingAs($this->sales)
            ->post(route('urls.store'), ['long_url' => 'https://example.com']);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('short_urls', [
            'user_id'    => $this->sales->id,
            'company_id' => $this->company->id,
        ]);
    }

    #[Test]
    public function manager_can_create_short_url(): void
    {
        $response = $this->actingAs($this->manager)
            ->post(route('urls.store'), ['long_url' => 'https://example.com']);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('short_urls', [
            'user_id'    => $this->manager->id,
            'company_id' => $this->company->id,
        ]);
    }

    // ── URL Validation ──

    #[Test]
    public function creating_short_url_requires_valid_url(): void
    {
        $response = $this->actingAs($this->member)
            ->post(route('urls.store'), ['long_url' => 'not-a-url']);

        $response->assertSessionHasErrors('long_url');
    }

    #[Test]
    public function creating_short_url_requires_long_url(): void
    {
        $response = $this->actingAs($this->member)
            ->post(route('urls.store'), []);

        $response->assertSessionHasErrors('long_url');
    }

    // ── Hit Counter ──

    #[Test]
    public function short_url_hit_counter_increments_on_redirect(): void
    {
        $url = ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'short_code' => 'hitcnt',
            'long_url'   => 'https://example.com',
            'hits'       => 0,
        ]);

        $this->actingAs($this->member)->get(route('url.redirect', 'hitcnt'));
        $this->actingAs($this->member)->get(route('url.redirect', 'hitcnt'));

        $this->assertDatabaseHas('short_urls', [
            'short_code' => 'hitcnt',
            'hits'       => 2,
        ]);
    }

    // ── CSV Download ──

    #[Test]
    public function member_can_download_csv_of_own_urls(): void
    {
        ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://example.com',
        ]);

        $response = $this->actingAs($this->member)
            ->get(route('urls.download'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    #[Test]
    public function admin_can_download_csv_of_company_urls(): void
    {
        ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://example.com',
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('urls.download'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    #[Test]
    public function super_admin_can_download_csv_of_all_urls(): void
    {
        ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('urls.download'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    // ── Date Filters ──

    #[Test]
    public function dashboard_supports_today_filter(): void
    {
        $response = $this->actingAs($this->member)
            ->get(route('dashboard', ['filter' => 'today']));

        $response->assertOk();
    }

    #[Test]
    public function dashboard_supports_last_week_filter(): void
    {
        $response = $this->actingAs($this->member)
            ->get(route('dashboard', ['filter' => 'last_week']));

        $response->assertOk();
    }

    #[Test]
    public function dashboard_supports_last_month_filter(): void
    {
        $response = $this->actingAs($this->member)
            ->get(route('dashboard', ['filter' => 'last_month']));

        $response->assertOk();
    }

    // ── Data Isolation ──

    #[Test]
    public function admin_csv_only_includes_own_company_urls(): void
    {
        $otherMember = User::factory()->create([
            'role'       => Role::Member,
            'company_id' => $this->otherCompany->id,
        ]);

        $ownUrl = ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://own-company.com',
        ]);

        $otherUrl = ShortUrl::factory()->create([
            'user_id'    => $otherMember->id,
            'company_id' => $this->otherCompany->id,
            'long_url'   => 'https://other-company.com',
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('urls.download'));

        $response->assertOk();
        $content = $response->getContent();
        $this->assertStringContainsString('own-company.com', $content);
        $this->assertStringNotContainsString('other-company.com', $content);
    }

    #[Test]
    public function member_csv_only_includes_own_urls(): void
    {
        $otherMember = User::factory()->create([
            'role'       => Role::Member,
            'company_id' => $this->company->id,
        ]);

        $ownUrl = ShortUrl::factory()->create([
            'user_id'    => $this->member->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://my-url.com',
        ]);

        $otherUrl = ShortUrl::factory()->create([
            'user_id'    => $otherMember->id,
            'company_id' => $this->company->id,
            'long_url'   => 'https://not-my-url.com',
        ]);

        $response = $this->actingAs($this->member)
            ->get(route('urls.download'));

        $response->assertOk();
        $content = $response->getContent();
        $this->assertStringContainsString('my-url.com', $content);
        $this->assertStringNotContainsString('not-my-url.com', $content);
    }
}
