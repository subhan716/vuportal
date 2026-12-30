<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    /** Kinds of activity, by the first word of the action. Everything else is a change. */
    public const array KINDS = [
        ['key' => 'added', 'label' => 'Added', 'verbs' => ['created', 'added']],
        ['key' => 'changed', 'label' => 'Changed', 'verbs' => []],
        ['key' => 'deleted', 'label' => 'Deleted', 'verbs' => ['deleted']],
        ['key' => 'account', 'label' => 'Sign-ins and passwords', 'verbs' => ['login', 'logout', 'signed', 'reset', 'changed']],
    ];

    /** The icon beside an entry of each kind. */
    public const array ICONS = ['added' => 'plus', 'changed' => 'edit', 'deleted' => 'close', 'account' => 'shield'];

    public $timestamps = false;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'description', 'ip_address', 'created_at'];

    protected $casts = ['created_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kind(): string
    {
        $verb = Str::before($this->action, '_');

        return collect(self::KINDS)->first(fn (array $kind): bool => in_array($verb, $kind['verbs'], true))['key'] ?? 'changed';
    }

    public function scopeOfKind(Builder $query, string $key): void
    {
        $verbs = collect(self::KINDS)->firstWhere('key', $key)['verbs'];

        if ($verbs === []) {
            $query->where(function (Builder $query): void {
                foreach (array_merge(...array_column(self::KINDS, 'verbs')) as $verb) {
                    $query->where('action', 'not like', "{$verb}%");
                }
            });

            return;
        }

        $query->where(function (Builder $query) use ($verbs): void {
            foreach ($verbs as $verb) {
                $query->orWhere('action', 'like', "{$verb}%");
            }
        });
    }

    public function localTime(): Carbon
    {
        return $this->created_at->copy()->setTimezone(config('app.display_timezone'));
    }
}
