<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Expense extends Model
{
    protected $fillable = [
        "group_id",
        "title",
        "amount",
        "split_type",
        "expense_date",
        "description",
        "is_reimbursment",
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function paidBy(): BelongsToMany
    {
        return $this->belongsToMany(Partecipant::class, ExpensePayer::class)
            ->as("payment")
            ->withPivot("amount");
    }

    public function partecipants(): BelongsToMany
    {
        return $this->belongsToMany(
            Partecipant::class,
            ExpensePartecipant::class,
        )
            ->as("share")
            ->withPivot("amount", "split_meta");
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id')
    }
}
