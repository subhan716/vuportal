<?php

namespace App\Http\Controllers;

use App\Models\ImportantDate;
use App\Models\SuccessStory;
use Illuminate\Contracts\View\View;

class SuccessStoryController extends Controller
{
    public function show(string $slug): View
    {
        $story = SuccessStory::active()->withArticle()->where('slug', $slug)->firstOrFail();

        return view('pages.success_stories.show', [
            'story' => $story,
            'otherStories' => SuccessStory::active()->withArticle()->whereKeyNot($story->getKey())->limit(3)->get(),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }
}
