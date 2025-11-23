<?php

namespace App\Models;

use Spatie\Activitylog\Models\Activity as BaseActivity;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ActivityLog extends BaseActivity
{
    /**
     * Get the user that triggered the activity.
     */
    public function causer(): MorphTo
    {
        if (config('activitylog.subject_returns_soft_deleted_models')) {
            return $this->morphTo()->withTrashed();
        }

        return $this->morphTo();
    }

    /**
     * Get the subject of the activity.
     */
    public function subject(): MorphTo
    {
        if (config('activitylog.subject_returns_soft_deleted_models')) {
            return $this->morphTo()->withTrashed();
        }

        return $this->morphTo();
    }

    /**
     * Scope a query to only include activities for a specific log name.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $logName
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInLog($query, $logName)
    {
        if (is_array($logName)) {
            return $query->whereIn('log_name', $logName);
        }

        return $query->where('log_name', $logName);
    }

    /**
     * Scope a query to only include activities for a specific causer.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param mixed $causer
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCausedBy($query, $causer)
    {
        if (is_null($causer)) {
            return $query;
        }

        return $query->where('causer_type', $causer->getMorphClass())
                    ->where('causer_id', $causer->getKey());
    }

    /**
     * Scope a query to only include activities for a specific subject.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param mixed $subject
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForSubject($query, $subject)
    {
        if (is_null($subject)) {
            return $query;
        }

        return $query->where('subject_type', $subject->getMorphClass())
                    ->where('subject_id', $subject->getKey());
    }

    /**
     * Get the formatted description of the activity.
     *
     * @return string
     */
    public function getDescriptionAttribute($value): string
    {
        return $this->getDescription();
    }

    /**
     * Get the formatted created at timestamp.
     *
     * @return string
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get the icon for the activity type.
     *
     * @return string
     */
    public function getIconAttribute(): string
    {
        switch ($this->event) {
            case 'created':
                return 'plus-circle';
            case 'updated':
                return 'pencil-alt';
            case 'deleted':
                return 'trash-alt';
            case 'restored':
                return 'trash-restore';
            default:
                return 'info-circle';
        }
    }

    /**
     * Get the CSS class for the activity type.
     *
     * @return string
     */
    public function getCssClassAttribute(): string
    {
        switch ($this->event) {
            case 'created':
                return 'success';
            case 'updated':
                return 'info';
            case 'deleted':
                return 'danger';
            case 'restored':
                return 'warning';
            default:
                return 'secondary';
        }
    }
}
