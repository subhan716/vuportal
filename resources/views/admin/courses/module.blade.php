{{-- One section of a course outline. Only one is open at a time. --}}
<form action="{{ $module ? route('admin.courses.modules.update', $module) : route('admin.courses.modules.store', $course) }}" method="POST" data-warn-unsaved class="mb-3 space-y-4 rounded-xl bg-canvas p-4">
    @csrf
    @if ($module)
        @method('PUT')
    @endif
    <x-admin.field label="Heading" name="module_title" bag="module" :value="$module?->title" required maxlength="150" />
    <x-admin.field label="Topics" name="module_topics" bag="module" type="textarea" :value="implode(PHP_EOL, $module->topics ?? [])" required rows="5" maxlength="10000" class="max-h-96" hint="One topic per line." />
    <div class="flex justify-end gap-2">
        <a href="{{ route('admin.courses.edit', $course) }}#outline" class="admin-btn min-h-10">Cancel</a>
        <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $module ? 'Save section' : 'Add section' }}</button>
    </div>
</form>
