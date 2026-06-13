<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExpensePartecipant extends Pivot
{
    public $timestamps = false;

    protected $fillable = [
        "expense_id",
        "partecipant_id",
        "amount",
        "split_meta",
    ];

    protected $cast = [
        "split_meta" => "array",
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function partecipant(): BelongsTo
    {
        return $this->belongsTo(Partecipant::class);
    }
}
