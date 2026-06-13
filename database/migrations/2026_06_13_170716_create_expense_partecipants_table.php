<?php

use App\Models\Expense;
use App\Models\Partecipant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("expense_partecipants", function (Blueprint $table) {
            $table
                ->foreignIdFor(Expense::class)
                ->constrained()
                ->cascadeOnDelete();
            $table
                ->foreignIdFor(Partecipant::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->unsignedInteger("amount");
            $table->json("split_meta")->nullable();

            $table->primary(["expense_id", "partecipant_id"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("expense_partecipants");
    }
};
