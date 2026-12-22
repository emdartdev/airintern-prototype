{{-- Fixed contact buttons. They hide while they would cover a control. The AI
     support chat joins this list later: add one more <li> at the top. --}}
<ul aria-label="{{ __('ui.contact.label') }}" x-data="contactButtons" :class="clear || 'pointer-events-none opacity-0 focus-within:pointer-events-auto focus-within:opacity-100'" class="float no-print end-4 grid gap-3 transition-opacity">
    @foreach(['whatsapp', 'messenger'] as $app)
        <li><a href="{{ config("academy.contact.$app") }}" target="_blank" rel="noopener" class="grid size-12 place-items-center rounded-full border-2 border-white bg-ink text-white shadow-float hover:bg-runway" aria-label="{{ __("ui.contact.$app") }} {{ __('ui.new_tab') }}"><x-icon set="brands" :name="$app" class="size-6" /></a></li>
    @endforeach
</ul>
