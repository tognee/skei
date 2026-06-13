<?php

namespace App\Traits;

use App\Models\ActivityLog;
use App\Models\Partecipant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function (Model $model) {
            self::logActivity($model, "created", null, $model->getAttributes());
        });

        static::updated(function (Model $model) {
            $dirtyFields = $model->getDirty();
            $oldValues = [];
            $newValues = [];

            foreach ($dirtyFields as $field => $newValue) {
                $oldValues[$field] = $model->getOriginal($field);
                $newValues[$field] = $newValue;
            }

            if (!empty($newValues)) {
                self::logActivity($model, "updated", $oldValues, $newValues);
            }
        });

        static::deleted(function (Model $model) {
            self::logActivity($model, "deleted", $model->getAttributes(), null);
        });
    }

    protected static function logActivity(
        Model $model,
        string $action,
        ?array $old = null,
        ?array $new = null,
    ) {
        $user_id = Auth::id();
        if (!$user_id) {
            return;
        }
        $group_id = $model->group_id ?? null;
        if (!$group_id) {
            return;
        }

        $partecipant_id = Partecipant::where("group_id", $group_id)
            ->where("user_id", $user_id)
            ->value("id");

        ActivityLog::create([
            "group_id" => $group_id,
            "user_id" => $user_id,
            "partecipant_id" => $partecipant_id,
            "loggable_type" => get_class($model),
            "loggable_id" => $model->id,
            "action" => $action,
            "old_values" => $old,
            "new_values" => $new,

            "ip_address" => Request::ip(),
            "user_agent" => Request::userAgent(),
        ]);
    }

    public function logs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, "loggable");
    }
}
