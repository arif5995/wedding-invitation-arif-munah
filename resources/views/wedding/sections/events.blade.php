<!-- Events Section -->
<section id="events" aria-labelledby="events-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-cream">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 sm:mb-16 reveal">
            <div class="ornament-divider justify-center mb-6 text-gold" aria-hidden="true">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <h2 id="events-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl text-charcoal mb-4">Acara Pernikahan</h2>
            <p class="text-charcoal-light max-w-2xl mx-auto text-responsive-base">Kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri rangkaian acara pernikahan kami</p>
        </div>

        <div class="space-y-6 sm:space-y-8">
            @foreach($wedding->events as $index => $event)
            <article class="bg-white rounded-2xl p-6 sm:p-8 lg:p-10 border border-gold-light/30 reveal reveal-delay-{{ min($index + 1, 6) }} hover:border-gold/50 transition-all duration-300" aria-labelledby="event-{{ $event->id }}-title">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-gold/10 text-gold-dark text-sm font-medium rounded-full whitespace-nowrap">
                                {{ ucfirst($event->type) }}
                            </span>
                            @if($event->maps_url)
                            <a href="{{ $event->maps_url }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1 border border-gold-light/50 text-gold-dark text-sm font-medium rounded-full hover:bg-gold/10 transition-colors flex items-center gap-2" aria-label="Buka lokasi {{ $event->title }} di Google Maps">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Lihat Lokasi
                            </a>
                            @endif
                        </div>
                        <h3 id="event-{{ $event->id }}-title" class="font-serif text-responsive-xl md:text-responsive-2xl text-charcoal mb-3">{{ $event->title }}</h3>
                        <dl class="flex flex-wrap gap-4 sm:gap-6 text-charcoal-light text-responsive-sm" role="list">
                            <dt class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <dd class="whitespace-nowrap">{{ $event->event_date->format('l, d F Y') }}</dd>
                            </dt>
                            @if($event->start_time)
                            <dt class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <dd class="whitespace-nowrap">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} {{ $event->end_time ? '- ' . \Carbon\Carbon::parse($event->end_time)->format('H:i') : '' }}</dd>
                            </dt>
                            @endif
                        </dl>
                    </div>
                    <div class="flex-1 text-sm md:text-base md:text-right">
                        @if($event->venue)
                        <div class="flex items-center gap-2 justify-end md:justify-end mb-2">
                            <svg class="w-5 h-5 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="font-medium text-charcoal">{{ $event->venue }}</span>
                        </div>
                        @endif
                        @if($event->address)
                        <address class="text-charcoal-light not-italic">{{ $event->address }}</address>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>