<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username')->unique()->after('id');
            $table->string('role', 20)->default(UserRole::Reader->value)->after('email');
            $table->string('first_name')->nullable()->after('username');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('gender', 16)->nullable()->after('phone');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->string('avatar_path')->nullable()->after('date_of_birth');
            $table->text('bio')->nullable()->after('avatar_path');
            $table->timestamp('last_login_at')->nullable()->after('email_verified_at');

            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropColumn([
                'username',
                'role',
                'first_name',
                'last_name',
                'phone',
                'gender',
                'date_of_birth',
                'avatar_path',
                'bio',
                'last_login_at',
            ]);
        });
    }
};
