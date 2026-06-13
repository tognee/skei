<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("groups", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->boolean("simplify_debts")->default(false);
            $table->boolean("is_one_to_one")->default(false);
            $table->string("one_to_one_hash")->nullable()->unique();
            $table
                ->foreignIdFor(User::class, "created_by_user_id")
                ->constrained()
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("groups");
    }
};
