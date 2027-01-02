<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 12)->default('DONOR')->index();
        });
        Schema::create('donors', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $t->string('address', 500)->nullable();
            $t->timestamps();
        });
        Schema::create('panti', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $t->string('panti_name');
            $t->string('city');
            $t->string('province')->default('Sulawesi Selatan');
            $t->string('address', 500);
            $t->unsignedInteger('resident_count');
            $t->boolean('verified')->default(false);
            $t->timestamps();
        });
        Schema::create('food_categories', function (Blueprint $t) {
            $t->string('code', 25)->primary();
            $t->string('name');
        });
        Schema::create('food_items', function (Blueprint $t) {
            $t->id();
            $t->string('category_code', 25);
            $t->foreign('category_code')->references('code')->on('food_categories')->restrictOnDelete();
            $t->string('name')->unique();
            $t->string('unit', 10);
        });
        Schema::create('panti_needs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('panti_id')->constrained('panti')->restrictOnDelete();
            $t->string('urgency', 10);
            $t->string('status', 20)->default('PENDING')->index();
            $t->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamp('verified_at')->nullable();
            $t->text('admin_note')->nullable();
            $t->timestamps();
        });
        Schema::create('panti_need_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('need_id')->constrained('panti_needs')->cascadeOnDelete();
            $t->foreignId('item_id')->constrained('food_items')->restrictOnDelete();
            $t->unsignedInteger('requested_quantity');
            $t->unsignedInteger('reserved_quantity')->default(0);
            $t->unsignedInteger('received_quantity')->default(0);
            $t->unique(['need_id', 'item_id']);
        });
        Schema::create('donations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->restrictOnDelete();
            $t->string('tracking_code', 40)->unique();
            $t->string('status', 25)->index();
            $t->string('donor_name');
            $t->boolean('is_anonymous')->default(false);
            $t->string('donor_address', 500);
            $t->string('delivery_method', 20);
            $t->string('courier_tracking_url', 1000)->nullable();
            $t->string('photo_path')->nullable();
            $t->timestamps();
        });
        Schema::create('donation_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('item_id')->constrained('food_items')->restrictOnDelete();
            $t->unsignedInteger('quantity');
            $t->unsignedInteger('approved_quantity')->default(0);
            $t->boolean('not_expired')->nullable();
            $t->boolean('not_damaged')->nullable();
            $t->boolean('stackable')->nullable();
            $t->unique(['donation_id', 'item_id']);
        });
        Schema::create('donation_status_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('changed_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->string('status', 25);
            $t->timestamp('changed_at');
        });
        Schema::create('qc_verifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donation_id')->unique()->constrained()->restrictOnDelete();
            $t->foreignId('verified_by')->constrained('users')->restrictOnDelete();
            $t->string('result', 10);
            $t->text('notes')->nullable();
            $t->timestamp('verified_at');
        });
        Schema::create('allocations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donation_id')->unique()->constrained()->restrictOnDelete();
            $t->foreignId('recipient_panti_id')->constrained('panti')->restrictOnDelete();
            $t->foreignId('need_id')->constrained('panti_needs')->restrictOnDelete();
            $t->foreignId('allocated_by')->constrained('users')->restrictOnDelete();
            $t->text('allocation_note')->nullable();
            $t->timestamp('allocated_at');
        });
        Schema::create('allocation_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('allocation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('donation_item_id')->constrained()->restrictOnDelete();
            $t->foreignId('need_item_id')->nullable()->constrained('panti_need_items')->restrictOnDelete();
            $t->unsignedInteger('quantity');
            $t->unsignedInteger('reserved_for_need')->default(0);
        });
        Schema::create('distributions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('allocation_id')->unique()->constrained()->restrictOnDelete();
            $t->string('courier', 30);
            $t->string('tracking_url', 1000)->nullable();
            $t->text('delivery_note')->nullable();
            $t->timestamp('distributed_at');
        });
        Schema::create('receipts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('distribution_id')->unique()->constrained()->restrictOnDelete();
            $t->foreignId('confirmed_by')->constrained('users')->restrictOnDelete();
            $t->timestamp('received_at');
        });
        Schema::create('receipt_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('receipt_id')->constrained()->cascadeOnDelete();
            $t->foreignId('allocation_item_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('received_quantity');
        });
        Schema::create('receipt_issues', function (Blueprint $t) {
            $t->id();
            $t->foreignId('distribution_id')->constrained()->restrictOnDelete();
            $t->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $t->text('description');
            $t->string('status', 12)->default('OPEN');
            $t->text('resolution_note')->nullable();
            $t->timestamp('resolved_at')->nullable();
            $t->timestamps();
        });
        Schema::create('panti_news', function (Blueprint $t) {
            $t->id();
            $t->foreignId('panti_id')->constrained('panti')->restrictOnDelete();
            $t->string('title');
            $t->text('content');
            $t->timestamp('published_at');
        });
        Schema::create('panti_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('panti_id')->constrained('panti')->restrictOnDelete();
            $t->string('title');
            $t->text('message');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['panti_messages', 'panti_news', 'receipt_issues', 'receipt_items', 'receipts', 'distributions', 'allocation_items', 'allocations', 'qc_verifications', 'donation_status_logs', 'donation_items', 'donations', 'panti_need_items', 'panti_needs', 'food_items', 'food_categories', 'panti', 'donors'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropIndex(['role']);
            $t->dropColumn('role');
        });
    }
};
