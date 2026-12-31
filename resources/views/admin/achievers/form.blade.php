@extends('admin.layouts.app')

@section('title', $achiever->exists ? 'Edit '.$achiever->name : 'Add student')
@section('page-title', $achiever->exists ? 'Edit student' : 'Add student')

@section('content')
    @php($back = \App\Services\AdminList::url('achievers.'.$achiever->type, ['type' => $achiever->type]))
    @php($type = old('type', $achiever->type))
    @php($photo = asset($achiever->photoPath()))
    @php($focus = (int) old('photo_focus', $achiever->photo_focus))

    <a href="{{ $back }}" class="-mt-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All achievers</a>

    <x-admin.banner :title="$achiever->name ?? 'New student'" icon="award" tone="navy" preview="name" class="mt-2">
        @if ($achiever->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $achiever->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $achiever->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            <span class="banner-pill">{{ Str::ucfirst($achiever->convocation_group ?? '') ?: 'No convocation' }}</span>
        @else
            They are placed first in their convocation.
        @endif
        @if ($achiever->exists && $achiever->is_active)
            <x-slot:actions>
                <a href="{{ route($achiever->type === 'gold_medalist' ? 'campus.gold-medalists' : 'campus.position-holders') }}" target="_blank" class="banner-btn">See the page <x-admin.icon name="external" class="h-4 w-4" /></a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <form action="{{ $achiever->exists ? route('admin.achievers.update', $achiever) : route('admin.achievers.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview data-photo data-photo-limit="5" class="mt-5">
        @csrf
        @if ($achiever->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_24rem]">
            <x-admin.card title="Details" icon="edit" tone="blue" class="min-w-0">
                    <div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_9rem]">
                        <fieldset class="min-w-0 sm:col-span-2">
                            <legend class="mb-1.5 font-medium">Shown under</legend>
                            <div class="grid grid-cols-2 gap-1 rounded-xl bg-canvas p-1 sm:max-w-sm">
                                @foreach (\App\Models\Achiever::TYPES as $key => $label)
                                    <label class="flex min-h-10 cursor-pointer items-center justify-center rounded-md px-3 text-center font-medium text-muted hover:text-ink has-checked:bg-surface has-checked:text-accent has-checked:shadow-sm has-focus-visible:outline-2 has-focus-visible:outline-accent">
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
                        <div class="rounded-xl bg-canvas p-4 sm:col-span-2"><x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this person." off="Hidden from visitors." :checked="(bool) ($errors->any() ? old('is_active') : $achiever->is_active)" /></div>
                    </div>
            </x-admin.card>

            <x-admin.card title="Photo and preview" icon="image" tone="gold" class="lg:sticky lg:top-20">
                    <div>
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
                    <div class="mt-5 space-y-4 border-t border-line pt-4">
                        <x-admin.photo-field name="image" :label="$achiever->image_path ? 'Change photo' : 'Choose photo'" :generic="$achiever->image_path ? \App\Models\Achiever::NO_PHOTO : null" />
                        @if (! $achiever->image_path)
                            <p class="text-muted">No photo? Leave this empty and the website shows the graduate drawing above.</p>
                        @endif
                        <x-admin.position-field name="photo_focus" label="Move the photo until the face is in view" :value="$achiever->photo_focus" />
                    </div>
            </x-admin.card>
        </div>
        <x-admin.save-bar :cancel="$back" :label="$achiever->exists ? 'Save student' : 'Add student'" />
    </form>
@endsection
