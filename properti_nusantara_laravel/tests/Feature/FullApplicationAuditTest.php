<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Inquiry;
use App\Models\Location;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FullApplicationAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private Category $category;
    private Location $location;
    private Property $property;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '08123456789',
        ]);

        $this->user = User::create([
            'name' => 'User Test',
            'email' => 'user@test.local',
            'password' => 'password',
            'role' => 'user',
            'phone' => '08129999999',
        ]);

        $this->category = Category::create(['name' => 'Rumah', 'description' => 'Hunian keluarga']);
        $this->location = Location::create(['city' => 'Bandar Lampung', 'province' => 'Lampung', 'address' => 'Pusat Kota']);

        $this->property = Property::create([
            'code' => 'PRP-TEST-001',
            'title' => 'Rumah Asri Lampung',
            'slug' => 'rumah-asri-lampung',
            'description' => 'Rumah nyaman strategis.',
            'price' => 850000000,
            'type' => 'dijual',
            'status' => 'tersedia',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area' => 120,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'agent_id' => $this->admin->id,
        ]);
    }

    public function test_authentication_login_register_and_logout_work(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();

        $this->post('/login', [
            'email' => $this->user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($this->user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/register', [
            'name' => 'Pendaftar Baru',
            'email' => 'baru@test.local',
            'phone' => '0811111111',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'baru@test.local',
            'role' => 'user',
        ]);
    }

    public function test_role_access_control_enforced_for_admin_and_user(): void
    {
        $this->actingAs($this->user);
        $this->get('/dashboard')->assertOk();
        $this->get('/favorit-saya')->assertOk();
        $this->get('/survei-saya')->assertOk();
        $this->get('/ringkasan-properti')->assertOk();

        $this->get('/laporan')->assertForbidden();
        $this->get('/admin/properti')->assertForbidden();
        $this->get('/admin/kategori')->assertForbidden();
        $this->get('/admin/lokasi')->assertForbidden();
        $this->get('/admin/agen')->assertForbidden();
        $this->get('/admin/survei')->assertForbidden();
        $this->get('/admin/transaksi')->assertForbidden();

        $this->actingAs($this->admin);
        $this->get('/dashboard')->assertOk();
        $this->get('/laporan')->assertOk();
        $this->get('/admin/properti')->assertOk();
        $this->get('/admin/kategori')->assertOk();
        $this->get('/admin/lokasi')->assertOk();
        $this->get('/admin/agen')->assertOk();
        $this->get('/admin/survei')->assertOk();
        $this->get('/admin/transaksi')->assertOk();
    }

    public function test_admin_cruds_connected_to_database(): void
    {
        $this->actingAs($this->admin);

        // Category CRUD
        $this->post('/admin/kategori', ['name' => 'Apartemen', 'description' => 'Hunian vertikal'])
            ->assertRedirect(route('admin.kategori.index'));
        $cat = Category::where('name', 'Apartemen')->firstOrFail();
        $this->put("/admin/kategori/{$cat->id}", ['name' => 'Apartemen Premium', 'description' => 'Updated'])
            ->assertRedirect(route('admin.kategori.index'));
        $this->delete("/admin/kategori/{$cat->id}")
            ->assertRedirect(route('admin.kategori.index'));
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);

        // Location CRUD
        $this->post('/admin/lokasi', ['city' => 'Bandung', 'province' => 'Jawa Barat', 'address' => 'Dago'])
            ->assertRedirect(route('admin.lokasi.index'));
        $loc = Location::where('city', 'Bandung')->firstOrFail();
        $this->put("/admin/lokasi/{$loc->id}", ['city' => 'Bandung Utara', 'province' => 'Jawa Barat', 'address' => 'Lembang'])
            ->assertRedirect(route('admin.lokasi.index'));
        $this->delete("/admin/lokasi/{$loc->id}")
            ->assertRedirect(route('admin.lokasi.index'));
        $this->assertDatabaseMissing('locations', ['id' => $loc->id]);

        // Property CRUD + PropertyCode generation
        $this->post('/admin/properti', [
            'title' => 'Villa Hijau',
            'description' => 'Villa nyaman sejuk.',
            'price' => 1200000000,
            'type' => 'dijual',
            'status' => 'tersedia',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area' => 210,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
        ])->assertRedirect(route('admin.properti.index'));

        $villa = Property::where('title', 'Villa Hijau')->firstOrFail();
        $this->assertStringStartsWith('PRP-', $villa->code);

        $this->put("/admin/properti/{$villa->id}", [
            'title' => 'Villa Hijau Baru',
            'description' => 'Diperbarui.',
            'price' => 1250000000,
            'type' => 'dijual',
            'status' => 'tersedia',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area' => 210,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
        ])->assertRedirect(route('admin.properti.index'));
        $this->assertDatabaseHas('properties', ['id' => $villa->id, 'title' => 'Villa Hijau Baru']);

        // Agent CRUD
        $this->post('/admin/agen', [
            'name' => 'Agen Baru',
            'email' => 'agenbaru@test.local',
            'phone' => '0813000000',
            'role' => 'admin',
            'password' => 'password123',
        ])->assertRedirect(route('admin.agen.index'));
        $newAgent = User::where('email', 'agenbaru@test.local')->firstOrFail();
        $this->delete("/admin/agen/{$newAgent->id}")->assertRedirect(route('admin.agen.index'));

        // Transaction CRUD + PropertyListing::markAsSold via TransactionService
        $this->post('/admin/transaksi', [
            'property_id' => $villa->id,
            'user_id' => $this->user->id,
            'amount' => 1250000000,
            'transaction_date' => date('Y-m-d'),
            'status' => 'selesai',
            'notes' => 'Lunas',
        ])->assertRedirect(route('admin.transaksi.index'));

        $this->assertDatabaseHas('properties', ['id' => $villa->id, 'status' => 'terjual']);
        $trx = Transaction::where('property_id', $villa->id)->firstOrFail();
        $this->assertStringStartsWith('TRX-', $trx->transaction_code);

        // Attempting second 'selesai' transaction on sold property must trigger InvalidPropertyOperationException -> validation error
        $this->post('/admin/transaksi', [
            'property_id' => $villa->id,
            'user_id' => $this->user->id,
            'amount' => 1250000000,
            'transaction_date' => date('Y-m-d'),
            'status' => 'selesai',
        ])->assertSessionHasErrors('property_id');

        $this->delete("/admin/properti/{$villa->id}")->assertRedirect(route('admin.properti.index'));
    }

    public function test_user_favorite_inquiry_smart_matching_and_installment_calculator(): void
    {
        // Public detail + InstallmentCalculator
        $this->get('/properti/' . $this->property->id . '?dp=20&rate=8&years=15')
            ->assertOk()
            ->assertSee('Simulasi Estimasi Cicilan');

        // Smart Matching database calculation
        $this->get('/smart-matching?max_budget=1000000000&city=Bandar+Lampung&type=dijual')
            ->assertOk()
            ->assertSee('Rumah Asri Lampung')
            ->assertSee('100%');

        // Invalid Smart Matching budget shows friendly error, not 500
        $this->get('/smart-matching?min_budget=2000000000&max_budget=500000000')
            ->assertOk()
            ->assertSee('Budget minimal tidak boleh lebih besar');

        // User favorites & survey inquiry
        $this->actingAs($this->user);
        $this->post('/properti/' . $this->property->id . '/favorit')->assertRedirect();
        $this->assertDatabaseHas('favorites', [
            'user_id' => $this->user->id,
            'property_id' => $this->property->id,
        ]);

        $this->post('/properti/' . $this->property->id . '/survei', [
            'visit_date' => date('Y-m-d'),
            'message' => 'Ingin lihat kondisi rumah.',
        ])->assertRedirect();

        $inquiry = Inquiry::where('user_id', $this->user->id)->firstOrFail();

        // Admin can update inquiry status
        $this->actingAs($this->admin);
        $this->put('/admin/survei/' . $inquiry->id, ['status' => 'disetujui'])
            ->assertRedirect(route('admin.survei.index'));
        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id, 'status' => 'disetujui']);
    }

    public function test_eloquent_relationships_work_correctly(): void
    {
        Favorite::create(['user_id' => $this->user->id, 'property_id' => $this->property->id]);
        Inquiry::create([
            'user_id' => $this->user->id,
            'property_id' => $this->property->id,
            'visit_date' => date('Y-m-d'),
            'status' => 'menunggu',
        ]);
        Transaction::create([
            'transaction_code' => 'TRX-REL-001',
            'user_id' => $this->user->id,
            'property_id' => $this->property->id,
            'amount' => 50000000,
            'transaction_date' => date('Y-m-d'),
            'status' => 'proses',
        ]);

        $this->assertSame($this->category->id, $this->property->category->id);
        $this->assertSame($this->location->id, $this->property->location->id);
        $this->assertSame($this->admin->id, $this->property->agent->id);
        $this->assertCount(1, $this->property->favorites);
        $this->assertCount(1, $this->property->inquiries);
        $this->assertCount(1, $this->property->transactions);

        $this->assertCount(1, $this->category->properties);
        $this->assertCount(1, $this->location->properties);
        $this->assertCount(1, $this->admin->properties);
        $this->assertCount(1, $this->user->favorites);
        $this->assertCount(1, $this->user->inquiries);
        $this->assertCount(1, $this->user->transactions);
    }
}

