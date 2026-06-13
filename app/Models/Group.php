<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use LogsActivity;

    protected $fillable = [
        "name",
        "simplify_debts",
        "is_one_to_one",
        "created_by_user_id",
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function partecipants(): HasMany
    {
        return $this->hasMany(Partecipant::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
