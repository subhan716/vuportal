<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactInquiry extends Model
{
    use SoftDeletes;

    public const STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'resolved' => 'Resolved'];

    protected $fillable = ['name', 'phone', 'email', 'inquiry', 'status', 'admin_notes'];

    /**
     * @param  array{status?: string, search?: string}  $filters
     */
    public function scopeFiltered(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
                $query->where(function (Builder $query) use ($term): void {
                    foreach (['name', 'email', 'phone', 'inquiry'] as $column) {
                        $query->orWhereRaw("{$column} like ? escape '!'", [$term]);
                    }
                });
            });
    }

    public function receivedAt(): CarbonInterface
    {
        return $this->created_at->copy()->setTimezone(config('app.display_timezone'));
    }

    /**
     * WhatsApp chat link when the phone number is a Pakistani mobile number.
     */
    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);

        return preg_match('/^(?:0092|92|0)?(3\d{9})$/', $digits, $match) ? 'https://wa.me/92'.$match[1] : null;
    }

    /**
     * Opens the admin's email app with the subject and the original message filled in.
     */
    public function replyUrl(): string
    {
        $quoted = '> '.str_replace("\n", "\n> ", str_replace("\r", '', $this->inquiry));
        $body = "Dear {$this->name},\n\n\n\nOn {$this->receivedAt()->format('j M Y')} you wrote:\n{$quoted}";

        return 'mailto:'.rawurlencode($this->email).'?subject='.rawurlencode('Your inquiry to Virtual University, Sialkot').'&body='.rawurlencode(str_replace("\n", "\r\n", $body));
    }
}
