{{-- The page with what is typed now. Beside the form on wide screens, and over it on others. --}}
<dialog data-page-preview data-url="{{ route('admin.pages.preview', [$page, $sectionKey]) }}" data-token="{{ csrf_token() }}" data-pages="{{ json_encode(\App\Services\PagePreview::urls($page, $sectionKey)) }}" aria-label="Preview" class="page-preview">
    <div class="flex items-center gap-2 border-b border-line py-1.5 pr-1.5 pl-4">
        <p class="mr-auto min-w-0 truncate"><span class="font-semibold">Preview</span> <span data-preview-state role="status" class="text-muted"></span></p>
        <div role="group" aria-label="Screen size" class="flex rounded-md bg-canvas p-0.5">
            @foreach (['1280' => 'Computer', '390' => 'Phone'] as $width => $device)
                <button type="button" data-preview-width="{{ $width }}" aria-pressed="false" class="min-h-9 rounded px-3 font-medium text-muted aria-pressed:bg-surface aria-pressed:text-ink aria-pressed:shadow-sm">{{ $device }}</button>
            @endforeach
        </div>
        <button type="button" data-preview-close aria-label="Close preview" class="grid h-10 w-10 shrink-0 place-items-center rounded-md text-muted hover:text-ink"><x-admin.icon name="close" /></button>
    </div>
    <div data-preview-stage class="relative min-h-0 flex-1 overflow-hidden bg-canvas"></div>
    <div data-preview-google hidden class="google-look border-t border-line p-4">
        <p class="mb-2 text-xs font-medium text-muted">About how it looks in Google</p>
        <p data-google-title class="line-clamp-2 text-lg leading-snug text-[#1a0dab]"></p>
        <p data-google-text class="mt-1 line-clamp-3 text-muted"></p>
    </div>
    <p data-preview-note hidden class="border-t border-line px-4 py-3 text-muted"></p>
</dialog>
