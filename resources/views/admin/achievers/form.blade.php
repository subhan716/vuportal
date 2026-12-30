@extends('admin.layouts.app')

@section('title', $achiever->exists ? 'Edit '.$achiever->name : 'Add student')
@section('page-title', $achiever->exists ? 'Edit student' : 'Add student')

@section('content')
    @php($back = \App\Services\AdminList::url('achievers.'.$achiever->type, ['type' => $achiever->type]))
    @php($type = old('type', $achiever->type))
    @php($photo = asset($achiever->photoPath()))
    @php($focus = (int) old('photo_focus', $achiever->photo_focus))

    <a href="{{ $back }}" class="-mt-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All achievers</a>
    <div class="mb-5 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
        <h2 class="min-w-0 text-xl font-semibold tracking-tight wrap-anywhere">{{ $achiever->exists ? $achiever->name : 'New student' }}</h2>
        @if ($achiever->exists && $achiever->is_active)
            <a href="{{ route($achiever->type === 'gold_medalist' ? 'campus.gold-medalists' : 'campus.position-holders') }}" target="_blank" class="admin-btn">See the page <x-admin.icon name="external" class="h-4 w-4" /></a>
        @endif
    </div>

    <form action="{{ $achiever->exists ? route('admin.achievers.update', $achiever) : route('admin.achievers.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview data-photo data-photo-limit="5">
        @csrf
        @if ($achiever->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="space-y-6">
                <section class="panel" aria-labelledby="details-heading">
                    <h3 id="details-heading" class="px-5 pt-5 text-base font-semibold">Details</h3>
                    <div class="grid gap-5 p-5 sm:grid-cols-[minmax(0,1fr)_9rem]">
                        <fieldset class="min-w-0 sm:col-span-2">
                            <legend class="mb-1.5 font-medium">Shown under</legend>
                            <div class="grid grid-cols-2 gap-1 rounded-lg bg-canvas p-1 sm:max-w-sm">
                                @foreach (\App\Models\Achiever::TYPES as $key => $label)
                                    <label class="flex min-h-10 cursor-pointer items-center justify-center rounded-md px-3 text-center font-medium text-muted hover:text-ink has-checked:bg-white has-checked:text-accent has-checked:shadow-sm has-focus-visible:outline-2 has-focus-visible:outline-accent">
                                        <input type="radio" name="type" value="{{ $key }}" @checked($type === $key) class="sr-only"> {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <div class="sm:col-span-2"><x-admin.field label="Name" name="name" :value="$achiever->name" required maxlength="150" /></div>
                        <div class="sm:col-span-2"><x-admin.field label="Achievement" name="degree" :value="$achiever->degree" required maxlength="180" hint="For example Gold medalist in BSCS, or 2nd Position in BSCS." /></div>
                        <x-admin.field label="Convocation" name="convocation_group" :value="$achiever->convocation_group" required maxlength="100" list="convocations" autocomplete="off" hint="Choose one from the list, or type a new one." />
                        <datalist id="convocations">
                            @foreach ($convocations as $convocation)
                                <option value="{{ $convocation }}"></option>
                            @endforeach
                        </datalist>
                        <x-admin.field label="CGPA (optional)" name="cgpa" type="number" :value="$achiever->cgpa" min="0" max="4" step="0.01" />
                    </div>
                </section>

                <section class="panel p-5" aria-label="Visibility">
                    <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this person." off="Hidden from visitors." :checked="(bool) ($errors->any() ? old('is_active') : $achiever->is_active)" />
                </section>
            </div>

            <div class="lg:sticky lg:top-20">
                <section class="panel" aria-labelledby="preview-heading">
                    <h3 id="preview-heading" class="px-5 pt-5 text-base font-semibold">Photo and preview</h3>
                    <div class="p-5">
                        @foreach (['gold_medalist' => [['Homepage', 'h-40 w-30', '50%'], ['Gold medalists page', 'h-40 w-[11.5rem] max-w-full', '15%']], 'position_holder' => [['Homepage', 'h-16 w-16', '50%'], ['Position holders page', 'h-32 w-28', '50%']]] as $key => $crops)
                            <div data-preview-for="{{ $key }}" @if ($type !== $key) hidden @endif class="flex items-end gap-3">
                                @foreach ($crops as [$place, $size, $height])
                                    <figure class="min-w-0">
                                        <div class="{{ $size }} overflow-hidden bg-canvas">
                                            <img data-photo-preview="photo_focus" src="{{ $photo }}" alt="" style="object-position: {{ $focus }}% {{ $height }}" class="h-full w-full object-cover">
                                        </div>
                                        <figcaption class="mt-1.5 text-xs text-muted">{{ $place }}</figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        @endforeach
                        <div class="mt-4 border-t-2 border-[#c5a25d] pt-3">
                            <p data-preview-text="name" data-preview-empty="Name" class="text-lg leading-tight font-medium tracking-tight wrap-anywhere">{{ old('name', $achiever->name) ?: 'Name' }}</p>
                            <p data-preview-text="degree" data-preview-empty="Achievement" class="mt-1 wrap-anywhere text-muted">{{ old('degree', $achiever->degree) ?: 'Achievement' }}</p>
                            <p @if (blank(old('cgpa', $achiever->cgpa))) hidden @endif class="mt-2 text-muted"><span data-preview-text="cgpa" class="text-2xl font-medium tracking-tight text-ink tabular-nums">{{ old('cgpa', $achiever->cgpa) }}</span> CGPA</p>
                        </div>
                    </div>
                    <div class="space-y-4 border-t border-line px-5 py-4">
                        <x-admin.photo-field name="image" :label="$achiever->image_path ? 'Change photo' : 'Choose photo'" :generic="$achiever->image_path ? \App\Models\Achiever::NO_PHOTO : null" />
                        @if (! $achiever->image_path)
                            <p class="text-muted">No photo? Leave this empty and the website shows the graduate drawing above.</p>
                        @endif
                        <x-admin.position-field name="photo_focus" label="Move the photo until the face is in view" :value="$achiever->photo_focus" />
                    </div>
                </section>
            </div>
        </div>
        <x-admin.save-bar :cancel="$back" :label="$achiever->exists ? 'Save student' : 'Add student'" />
    </form>
@endsection
