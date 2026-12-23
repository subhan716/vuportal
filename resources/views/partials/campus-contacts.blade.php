<div class="grid gap-8 md:grid-cols-2">
    @foreach ($contact['campuses'] as $campus)
        <section class="border-t-2 border-ink pt-5">
            <h3 class="font-display text-2xl font-medium text-ink">{{ $campus['name'] }}</h3>
            <p class="mt-1 text-base text-prose">{{ $campus['address'] }}</p>
            <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-base text-ink">
                <dt class="text-prose">{{ $labels->text('label_code') }}</dt><dd>{{ $campus['code'] }}</dd>
                <dt class="text-prose">{{ $labels->text('label_phone') }}</dt><dd><a href="tel:{{ $campus['tel'] }}" class="text-link">{{ $campus['phone'] }}</a></dd>
                <dt class="text-prose">{{ $labels->text('label_whatsapp') }}</dt><dd><a href="{{ $campus['whatsapp_url'] }}" target="_blank" rel="noopener" class="text-link">{{ $campus['whatsapp'] }}</a></dd>
            </dl>
            <iframe src="{{ $campus['map'] }}" title="Map of {{ $campus['name'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                    class="mt-4 aspect-[4/3] w-full border border-rule"></iframe>
        </section>
    @endforeach
</div>
