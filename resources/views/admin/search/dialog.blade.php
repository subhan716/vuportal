<dialog data-quick-search data-url="{{ route('admin.search') }}" aria-label="Quick search" class="mx-auto mt-3 w-[calc(100%-1.5rem)] max-w-xl overflow-hidden rounded-lg bg-surface text-ink shadow-xl backdrop:bg-black/50 sm:mt-24">
    <div class="flex items-center gap-3 border-b border-line pr-2 pl-4">
        <x-admin.icon name="search" class="text-muted" />
        <input type="text" enterkeyhint="go" role="combobox" aria-label="Search the admin panel" aria-expanded="false" aria-controls="quick-results" aria-autocomplete="list" autocomplete="off" spellcheck="false" maxlength="100" placeholder="Search the admin panel" class="h-14 min-w-0 flex-1 bg-transparent text-base outline-none">
        <button type="button" data-quick-close aria-label="Close search" class="grid h-11 w-11 shrink-0 place-items-center rounded-md text-muted hover:text-ink"><x-admin.icon name="close" /></button>
    </div>
    <div id="quick-results" role="listbox" aria-label="Results" class="max-h-[min(26rem,60dvh)] overflow-y-auto overscroll-contain p-2" hidden></div>
    <p data-quick-hint class="px-5 py-8 text-center text-muted">Type a name, a title or a part of the website, such as an event, a student or “phone”.</p>
    <p data-quick-status role="status" class="sr-only"></p>
</dialog>
