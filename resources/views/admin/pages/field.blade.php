@if ($field['type'] === 'photo')
    @php($positionKey = collect($section['fields'])->search(fn (array $other): bool => ($other['photo'] ?? null) === $key) ?: null)
    @php($preview = $field['preview'] ?? null)
    @if ($preview)
        <p class="mb-1.5 font-medium">{{ $field['label'] }}</p>
    @endif
    <div data-photo data-photo-limit="{{ $field['mb'] ?? 5 }}" @class(['gap-5', 'grid sm:grid-cols-[16rem_minmax(0,1fr)]' => ! $preview, 'flex flex-wrap items-center' => $preview === 'logo', 'grid' => $preview === 'poster'])>
        <img data-photo-preview="{{ $positionKey }}" src="{{ asset($content->text($key)) }}" alt="{{ $field['label'] }} now on the page"
             @if ($positionKey) style="object-position: {{ (int) old($positionKey, $content->text($positionKey)) }}% 50%" @endif @class(['bg-canvas', 'aspect-[4/3] w-full rounded-xl object-cover' => ! $preview, 'h-24 w-24 rounded-full border border-line object-cover' => $preview === 'logo', 'h-72 w-full rounded-xl object-contain' => $preview === 'poster'])>
        <div data-edit-only class="space-y-4">
            <x-admin.photo-field :name="$key" label="{{ $preview === 'logo' ? 'Change logo' : 'Change photo' }}" :limit="$field['mb'] ?? 5" :original="$content->isChanged($key) ? $field['default'] : null" />
            @if ($positionKey)
                <x-admin.position-field :name="$positionKey" :label="$section['fields'][$positionKey]['label']" :value="$content->text($positionKey)" />
            @endif
        </div>
    </div>
@elseif ($field['type'] === 'pdf')
    @php($error = $errors->first($key))
    <p class="mb-1.5 font-medium">{{ $field['label'] }}</p>
    <div data-file data-file-limit="{{ $field['mb'] }}" class="flex flex-wrap items-center gap-3">
        <a href="{{ asset($content->text($key)) }}" target="_blank" class="admin-btn min-h-10"><x-admin.icon name="file" class="h-4 w-4" /> Open the current PDF</a>
        <label data-edit-only class="admin-btn min-h-10 cursor-pointer has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
            <input type="file" name="{{ $key }}" accept="application/pdf" data-file-input aria-describedby="{{ $key }}-hint" @if ($error) aria-invalid="true" @endif class="sr-only"> Choose another PDF
        </label>
        @if ($content->isChanged($key))
            <label data-edit-only class="inline-flex min-h-10 items-center gap-2"><input type="checkbox" name="{{ $key }}_original" value="1" class="h-4 w-4 accent-accent"> Use the original PDF</label>
        @endif
        <p id="{{ $key }}-hint" data-edit-only data-file-hint aria-live="polite" class="w-full {{ $error ? 'text-red-700' : 'text-muted' }}">{{ $error ?: "PDF, up to {$field['mb']} MB." }}</p>
    </div>
@elseif ($field['type'] !== 'position')
    @php($isLong = in_array($field['type'], ['list', 'pairs', 'links'], true) || ($field['max'] ?? 0) > 1000)
    <x-admin.field :label="$field['label']" :name="$key" :type="match ($field['type']) { 'text', 'email', 'number' => $field['type'], 'phone' => 'tel', 'url', 'video' => 'url', default => 'textarea' }" :value="$content->text($key)" :hint="$field['hint'] ?? ($field['type'] === 'list' ? 'One item per line.' : null)"
                   :placeholder="$field['default']" class="max-h-[26rem]" :maxlength="match ($field['type']) { 'list', 'pairs', 'links' => 5000, 'map' => 2000, 'url', 'video' => 255, 'email' => 150, 'phone' => 40, default => $field['max'] ?? 200 }" :rows="$isLong ? 6 : ($field['type'] === 'phones' ? 3 : 2)" :min="$field['type'] === 'number' ? 0 : null" />
    @if ($field['type'] === 'map')
        <iframe src="{{ $content->text($key) }}" title="The map now on the website" loading="lazy" class="mt-3 h-52 w-full rounded-xl border border-line"></iframe>
    @endif
@endif
