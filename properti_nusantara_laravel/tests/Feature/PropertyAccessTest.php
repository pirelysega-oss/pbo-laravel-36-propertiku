<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
class PropertyAccessTest extends TestCase {
 use RefreshDatabase;
 public function test_guest_can_view_property_catalog(): void {
  $this->get('/')->assertOk();
 }
 public function test_user_cannot_open_admin_report(): void {
  $user=User::create(['name'=>'User','email'=>'u@example.test','password'=>bcrypt('password'),'role'=>'user']);
  $this->actingAs($user)->get('/laporan')->assertForbidden();
 }
}
