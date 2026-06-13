<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExpensePayer extends Pivot
{
    public $timestamps = false;

    protected $fillable = ["expense_id", "partecipant_id", "amount"];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function partecipant(): BelongsTo
    {
        return $this->belongsTo(Partecipant::class);
    }
}
