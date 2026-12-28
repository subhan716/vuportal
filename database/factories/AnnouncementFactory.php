<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * A popup that is live today.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $today = Carbon::today('Asia/Karachi');

        return [
            'title' => fake()->unique()->sentence(4),
            'body' => fake()->sentence(),
            'starts_on' => $today->toDateString(),
            'ends_on' => $today->copy()->addWeek()->toDateString(),
            'in_popup' => true,
            'in_bar' => false,
            'show_campuses' => false,
            'sort_order' => 1,
            'is_active' => true,
        ];
    }

    public function inBar(): static
    {
        return $this->state(['in_popup' => false, 'in_bar' => true]);
    }
}
