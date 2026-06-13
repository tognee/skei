<?php

use App\Models\Group;
use App\Models\Partecipant;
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
        Schema::create("activity_logs", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignIdFor(Group::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(User::class)->constrained()->nullOnDelete();
            $table
                ->foreignIdFor(Partecipant::class)
                ->constrained()
                ->nullOnDelete();
            $table->nullableMorphs("loggable");
            $table->string("action");
            $table->string("description")->nullable();
            $table->json("old_values")->nullable();
            $table->json("new_values")->nullable();

            $table->string("ip_address", 45)->nullable();
            $table->text("user_agent")->nullable();

            $table->timestamp("created_at")->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("activity_logs");
    }
};
