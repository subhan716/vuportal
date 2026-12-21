<?php

namespace App\Services;

use App\Models\ImportantDate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PortalCache
{
    public static function importantDates(): Collection
    {
        $json = Cache::remember('important_dates_v3', 600, fn () => json_encode(
            ImportantDate::active()->get()->map(fn ($i) => $i->only(['date_label', 'title', 'url']))->all()
        ));

        return collect(json_decode($json));
    }
}
