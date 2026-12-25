<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status')->default('active')->index();
            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tenant_user', function (Blueprint $table) {
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('active');
            $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->primary(['tenant_id', 'user_id']);
        });

        Schema::table('people', function (Blueprint $table) {
            $table->foreignId('tenant_id')->after('id')->constrained()->cascadeOnDelete();
            $table->index(['tenant_id', 'full_name']);
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->dropUnique(['name']);
            $table->foreignId('tenant_id')->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['tenant_id', 'name']);
        });

        Schema::table('role_user', function (Blueprint $table) {
            $table->foreignId('tenant_id')->after('user_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('role_user', fn (Blueprint $table) => $table->dropConstrainedForeignId('tenant_id'));
        Schema::table('roles', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'name']);
            $table->dropConstrainedForeignId('tenant_id');
            $table->unique('name');
        });
        Schema::table('people', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'full_name']);
            $table->dropConstrainedForeignId('tenant_id');
        });
        Schema::dropIfExists('tenant_user');
        Schema::dropIfExists('tenants');
    }
};
