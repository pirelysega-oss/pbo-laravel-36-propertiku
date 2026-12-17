<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name');$t->text('description')->nullable();$t->timestamps();});
  Schema::create('locations',function(Blueprint $t){$t->id();$t->string('city');$t->string('province');$t->text('address')->nullable();$t->timestamps();});
  Schema::create('properties',function(Blueprint $t){$t->id();$t->string('title');$t->string('slug')->unique();$t->longText('description');$t->decimal('price',15,2);$t->string('type');$t->string('status')->default('tersedia');$t->unsignedInteger('bedrooms')->nullable();$t->unsignedInteger('bathrooms')->nullable();$t->decimal('area',10,2)->nullable();$t->string('image_url')->nullable();$t->foreignId('category_id')->constrained()->cascadeOnDelete();$t->foreignId('location_id')->constrained()->cascadeOnDelete();$t->foreignId('agent_id')->constrained('users')->cascadeOnDelete();$t->timestamps();});
  Schema::create('favorites',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('property_id')->constrained()->cascadeOnDelete();$t->unique(['user_id','property_id']);$t->timestamps();});
  Schema::create('inquiries',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('property_id')->constrained()->cascadeOnDelete();$t->date('visit_date');$t->text('message')->nullable();$t->string('status')->default('menunggu');$t->timestamps();});
  Schema::create('transactions',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('property_id')->constrained()->cascadeOnDelete();$t->decimal('amount',15,2);$t->date('transaction_date');$t->string('status')->default('proses');$t->text('notes')->nullable();$t->timestamps();});
 }
 public function down(): void { foreach(['transactions','inquiries','favorites','properties','locations','categories'] as $table) Schema::dropIfExists($table); }
};
