<?php

declare(strict_types=1);

use App\Models\User;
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
        Schema::create('links', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->timestamps();
            $table->softDeletes();
            $table->string('origin')->index()->comment("Оригинальная ссылка");
            $table->string("short")->index()->unique()->comment("Сокращенная ссылка");
            $table->foreignIdFor(User::class, "user_id")->constrained(table: "users", column: "id");
            $table->integer("clicks_count")->comment("Число перешедших людей")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
