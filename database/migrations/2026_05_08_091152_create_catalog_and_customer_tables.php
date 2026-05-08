<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('category_name');
            $table->string('category_image')->nullable();
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['business_id', 'category_name']);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('sku')->nullable();
            $table->string('product_code')->nullable();
            $table->string('product_image')->nullable();
            $table->decimal('purchase_price', 10, 2)->default(0);
            $table->decimal('sale_price', 10, 2)->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->unsignedInteger('low_stock_alert')->default(0);
            $table->text('description')->nullable();
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['business_id', 'product_name']);
            $table->index(['business_id', 'stock_quantity']);
            $table->unique(['business_id', 'sku']);
            $table->unique(['business_id', 'product_code']);
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('whatsapp_number', 20);
            $table->string('whatsapp_normalized', 20)->nullable()->index();
            $table->string('phone', 20)->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->text('address')->nullable();
            $table->string('city')->nullable()->index();
            $table->text('notes')->nullable();
            $table->timestamp('follow_up_at')->nullable()->index();
            $table->text('follow_up_notes')->nullable();
            $table->boolean('is_vip')->default(false)->index();
            $table->decimal('lifetime_value', 12, 2)->default(0);
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['business_id', 'customer_name']);
        });

        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('courier_name');
            $table->string('contact_number', 20)->nullable();
            $table->string('tracking_url')->nullable();
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['business_id', 'courier_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
