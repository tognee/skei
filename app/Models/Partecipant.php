<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Partecipant extends Model
{
    use LogsActivity;

    protected $fillable = ["group_id", "user_id", "name"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function owedExpenses(): BelongsToMany
    {
        return $this->belongsToMany(Expense::class, ExpensePartecipant::class)
            ->as("share")
            ->withPivot("amount", "split_meta");
    }

    public function paidExpenses(): BelongsToMany
    {
        return $this->belongsToMany(Expense::class, ExpensePayer::class)
            ->as("payment")
            ->withPivot("amount");
    }
}
