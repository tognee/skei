<?php

use App\Models\Group;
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
        Schema::create("expenses", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignIdFor(Group::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string("title");
            $table->unsignedInteger("amount");
            $table->string("split_type")->default("EQ");
            $table->timestamp("expense_date");
            $table->text("description")->nullable();
            $table->boolean("is_reimbursment")->default(false);
            $table
                ->foreignIdFor(User::class, "created_by_user_id")
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("expenses");
    }
};
