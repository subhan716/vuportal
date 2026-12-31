<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    /**
     * Results for the quick search, as a piece of a page.
     */
    public function __invoke(Request $request, AdminSearch $adminSearch): View
    {
        $search = $request->query('search');
        $search = is_string($search) ? Str::limit(trim($search), 100, '') : '';

        return view('admin.search.results', ['search' => $search, ...$adminSearch->find($search, $request->user())]);
    }
}
