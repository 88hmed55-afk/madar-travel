<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('event_key', 80);
            $table->string('locale', 5);
            $table->string('channel', 20); // database | mail | sms | whatsapp
            $table->string('subject', 190)->nullable();
            $table->longText('body');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->unique(['event_key', 'locale', 'channel'], 'notification_templates_unique');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('event_key', 80)->index();
            $table->string('recipient_type', 40);
            $table->unsignedBigInteger('recipient_id');
            $table->string('locale', 5)->default('ar');
            $table->string('title', 190);
            $table->text('body')->nullable();
            $table->string('link', 255)->nullable();
            $table->string('status', 20)->default('unread')->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['recipient_type', 'recipient_id', 'status']);
        });

        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('notification_id');
            $table->string('channel', 20);
            $table->string('provider', 60)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('redacted_error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->foreign('notification_id')->references('id')->on('notifications')->restrictOnDelete();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_type', 40)->nullable();
            $table->string('action', 100)->index();
            $table->string('subject_type', 100)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('correlation_id', 60)->nullable()->index();
            $table->text('description')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
            $table->index(['occurred_at', 'action']);
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->text('value')->nullable();
            $table->string('group', 60)->default('general')->index();
            $table->boolean('is_encrypted')->default(false);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('integration_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 80);
            $table->string('purpose', 40); // air | hotel | payment | notification
            $table->string('credentials_reference', 150)->nullable();
            $table->string('environment', 20)->default('sandbox');
            $table->string('status', 20)->default('disabled')->index();
            $table->timestamps();
            $table->unique(['provider', 'purpose', 'environment'], 'integration_accounts_unique');
        });

        Schema::create('integration_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('integration_account_id')->nullable();
            $table->string('operation', 100)->index();
            $table->string('correlation_id', 60)->nullable()->index();
            $table->string('status', 20)->default('success');
            $table->json('redacted_request')->nullable();
            $table->json('redacted_response')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();
            $table->foreign('integration_account_id')->references('id')->on('integration_accounts')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        foreach ([
            'integration_logs', 'integration_accounts', 'system_settings', 'activity_logs',
            'notification_deliveries', 'notifications', 'notification_templates',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
