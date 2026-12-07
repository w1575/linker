<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected const string TABLE_NAME = 'user_roles';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(static::TABLE_NAME, function (Blueprint $table) {
            $table->foreignIdFor(User::class)->constrained();
            $table->enum("role", Role::values());
            $table->unique(['user_id', 'role'])->index();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(static::TABLE_NAME);
    }
};
