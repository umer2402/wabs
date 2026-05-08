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
        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('template_name');
            $table->string('template_type')->index();
            $table->string('category')->nullable()->index();
            $table->string('language')->default('en');
            $table->longText('message_body');
            $table->json('variables')->nullable();
            $table->string('approval_status')->default('Draft')->index();
            $table->string('meta_template_id')->nullable()->index();
            $table->boolean('is_default')->default(false);
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['business_id', 'template_name']);
        });

        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('whatsapp_templates')->nullOnDelete();
            $table->string('phone_number', 20)->index();
            $table->longText('message_body');
            $table->string('send_type')->default('click_to_send')->index();
            $table->string('status')->default('opened')->index();
            $table->string('provider_message_id')->nullable()->index();
            $table->longText('api_response')->nullable();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('whatsapp_api_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone_number_id')->nullable();
            $table->string('business_account_id')->nullable();
            $table->longText('access_token')->nullable();
            $table->string('webhook_verify_token')->nullable();
            $table->string('app_secret')->nullable();
            $table->string('api_status')->default('inactive')->index();
            $table->timestamps();
        });

        Schema::create('whatsapp_incoming_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_number', 20)->index();
            $table->string('message_type')->default('text')->index();
            $table->longText('message_body')->nullable();
            $table->string('media_url')->nullable();
            $table->string('message_id')->nullable()->unique();
            $table->json('status_payload')->nullable();
            $table->string('direction')->default('incoming')->index();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('received_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('whatsapp_message_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('whatsapp_message_id')->constrained('whatsapp_messages')->cascadeOnDelete();
            $table->string('meta_message_id')->nullable()->index();
            $table->string('status')->index();
            $table->json('payload')->nullable();
            $table->timestamp('status_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('trigger_event')->index();
            $table->foreignId('template_id')->nullable()->constrained('whatsapp_templates')->nullOnDelete();
            $table->string('send_via')->default('click_to_send');
            $table->unsignedInteger('delay_minutes')->default(0);
            $table->boolean('is_enabled')->default(true)->index();
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automation_rules');
        Schema::dropIfExists('whatsapp_message_statuses');
        Schema::dropIfExists('whatsapp_incoming_messages');
        Schema::dropIfExists('whatsapp_api_settings');
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('whatsapp_templates');
    }
};
