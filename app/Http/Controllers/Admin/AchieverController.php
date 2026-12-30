<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achiever;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AchieverController extends Controller
{
    public function index(Request $request): View
    {
        $type = $this->type($request);
        $convocations = Achiever::where('type', $type)->whereNotNull('convocation_group')->orderBy('sort_order')->pluck('convocation_group')->unique();
        $list = new AdminList($request, "achievers.{$type}", [
            'convocation' => ['label' => 'Convocation', 'all' => 'All convocations', 'options' => $convocations->mapWithKeys(fn (string $name): array => [$name => Str::ucfirst($name)])->all()],
            'status' => AdminList::STATUS,
        ]);

        return view('admin.achievers.index', [
            'type' => $type,
            'list' => $list,
            'achievers' => $list->paginate(
                Achiever::where('type', $type)->when($list->chosen['convocation'] ?? null, fn (Builder $query, string $name) => $query->where('convocation_group', $name)),
                ['name', 'degree', 'convocation_group'],
            ),
            'counts' => Achiever::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new Achiever(['type' => $this->type($request), 'is_active' => true, 'photo_focus' => 50]));
    }

    public function store(Request $request): RedirectResponse
    {
        $achiever = Achiever::create($this->validated($request));
        $this->placeInConvocation($achiever);
        ActivityLogger::log('created_achiever', $achiever, "Added achiever: {$achiever->name}");

        return redirect()->route('admin.achievers.index', ['type' => $achiever->type])->with('success', "“{$achiever->name}” added to the {$achiever->convocation_group}.");
    }

    public function edit(Achiever $achiever): View
    {
        return $this->form($achiever);
    }

    public function update(Request $request, Achiever $achiever): RedirectResponse
    {
        $data = $this->validated($request);
        $previousPhoto = $achiever->image_path;

        $achiever->update($data);
        if ($achiever->wasChanged('image_path')) {
            PhotoStorage::delete($previousPhoto);
        }
        if ($achiever->wasChanged(['type', 'convocation_group'])) {
            $this->placeInConvocation($achiever);
        }
        ActivityLogger::log('updated_achiever', $achiever, "Updated achiever: {$achiever->name}");

        return $this->toList($achiever, "“{$achiever->name}” saved.");
    }

    public function destroy(Achiever $achiever): RedirectResponse
    {
        $achiever->delete();
        PhotoStorage::delete($achiever->image_path);
        ActivityLogger::log('deleted_achiever', null, "Deleted achiever: {$achiever->name}");

        return $this->toList($achiever, "“{$achiever->name}” deleted.");
    }

    private function form(Achiever $achiever): View
    {
        return view('admin.achievers.form', [
            'achiever' => $achiever,
            'convocations' => Achiever::whereNotNull('convocation_group')->orderBy('sort_order')->pluck('convocation_group')->unique(),
        ]);
    }

    private function type(Request $request): string
    {
        $type = $request->query('type');

        return is_string($type) && isset(Achiever::TYPES[$type]) ? $type : array_key_first(Achiever::TYPES);
    }

    /**
     * Put an achiever first in their convocation, after everyone from later ones.
     */
    private function placeInConvocation(Achiever $achiever): void
    {
        $siblings = Achiever::where('type', $achiever->type);
        $later = $siblings->clone()->whereKeyNot($achiever->getKey())->orderBy('sort_order')->orderBy('id')->get()
            ->takeWhile(fn (Achiever $sibling): bool => $sibling->convocationNumber() > $achiever->convocationNumber());

        ListOrder::place($achiever, $later->count() + 1, $siblings);
    }

    private function toList(Achiever $achiever, ?string $message = null): RedirectResponse
    {
        $redirect = redirect()->to(AdminList::url("achievers.{$achiever->type}", ['type' => $achiever->type]));

        return $message ? $redirect->with('success', $message) : $redirect;
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Achiever::TYPES))],
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:180'],
            'convocation_group' => ['required', 'string', 'max:100'],
            'cgpa' => ['nullable', 'numeric', 'between:0,4'],
            'image' => ['nullable', ...PhotoStorage::RULES],
            'photo_focus' => ['required', 'integer', 'between:0,100'],
        ], ['image.*' => PhotoStorage::MESSAGE], ['degree' => 'achievement', 'convocation_group' => 'convocation', 'cgpa' => 'CGPA']);

        if ($request->hasFile('image')) {
            $data['image_path'] = PhotoStorage::store($request->file('image'), 'achievers');
        } elseif ($request->boolean('image_removed')) {
            $data = [...$data, 'image_path' => null, 'photo_focus' => 50];
        }

        return [...Arr::except($data, 'image'), 'is_active' => $request->boolean('is_active')];
    }
}
