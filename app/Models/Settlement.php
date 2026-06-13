<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settlement extends Model
{
    public $timestamps = false;

    protected $fillable = ["group_id", "settled_at"];

    protected $cast = [
        "settled_at" => "datetime",
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
