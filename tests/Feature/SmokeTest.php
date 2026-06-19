<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\CmsSeeder;
use Database\Seeders\DemoUsersSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RolesAndPermissionsSeeder::class,
            CatalogSeeder::class,
            DemoUsersSeeder::class,
            CmsSeeder::class,
        ]);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_public_pages_load(): void
    {
        $this->get('/')->assertOk();
        $this->get('/search')->assertOk();
        $this->get('/cart')->assertOk();
        $this->get('/rfq')->assertOk();
        $this->get('/compare')->assertOk();
        $this->get('/support')->assertOk();
        $this->get('/blog')->assertOk();
        $this->get('/page/about-us')->assertOk();
    }

    public function test_customer_dashboards_load(): void
    {
        $this->actingAs($this->user('customer@PU.test'));
        foreach (['/account', '/account/orders', '/account/invoices', '/account/rfqs',
                  '/account/wishlist', '/account/returns', '/account/addresses', '/account/tickets'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_dealer_dashboards_load(): void
    {
        $this->actingAs($this->user('dealer@PU.test'));
        foreach (['/dealer', '/dealer/pricing', '/dealer/bulk-upload',
                  '/dealer/rfqs', '/dealer/orders', '/dealer/credit', '/dealer/reports'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_distributor_dashboards_load(): void
    {
        $this->actingAs($this->user('distributor@PU.test'));
        foreach (['/distributor', '/distributor/dealers', '/distributor/onboarding',
                  '/distributor/stock', '/distributor/analytics'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_panel_loads(): void
    {
        $this->actingAs($this->user('admin@PU.test'));
        foreach (['/admin', '/admin/products', '/admin/categories', '/admin/pricing',
                  '/admin/orders', '/admin/rfqs', '/admin/users', '/admin/promotions',
                  '/admin/pages', '/admin/tickets', '/admin/audit'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_rbac_blocks_customer_from_admin(): void
    {
        $this->actingAs($this->user('customer@PU.test'));
        $this->get('/admin')->assertForbidden();
        $this->get('/distributor')->assertForbidden();
    }
}
