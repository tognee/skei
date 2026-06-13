<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        "group_id",
        "user_id",
        "participant_id",
        "loggable_type",
        "loggable_id",
        "action",
        "description",
        "old_values",
        "new_values",
        "ip_address",
        "user_agent",
    ];

    protected $casts = [
        "old_values" => "array",
        "new_values" => "array",
        "created_at" => "datetime",
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function loggable(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function partecipant(): BelongsTo
    {
        return $this->belongsTo(Partecipant::class);
    }
}
