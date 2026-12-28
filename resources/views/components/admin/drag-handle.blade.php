@props(['label'])

<button type="button" data-drag aria-label="Move {{ $label }}. Drag, or use the up and down arrow keys." title="Drag to change the order" class="grid h-10 w-9 shrink-0 cursor-grab touch-none place-items-center rounded text-muted hover:bg-canvas hover:text-ink"><x-admin.icon name="grip" /></button>
