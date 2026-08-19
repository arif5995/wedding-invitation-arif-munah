<!-- Love Story Section -->
<section id="story" aria-labelledby="story-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10 sm:mb-16 reveal">
            <div class="ornament-divider justify-center mb-6 text-gold" aria-hidden="true">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <h2 id="story-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl text-charcoal mb-4">Cerita Kami</h2>
            <p class="text-charcoal-light max-w-2xl mx-auto text-responsive-base">Perjalanan cinta kami dari pertemuan pertama hingga hari bahagia ini</p>
        </div>

        <div class="relative">
            <!-- Timeline line -->
            <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-gold-light via-gold to-gold-light -translate-x-1/2" aria-hidden="true"></div>

            <div class="space-y-10 sm:space-y-12" role="list" aria-label="Cerita cinta">
                @foreach($wedding->loveStories as $index => $story)
                <article class="reveal reveal-delay-{{ min($index + 1, 6) }}" role="listitem">
                    <div class="flex flex-col md:flex-row {{ $index % 2 === 1 ? 'md:flex-row-reverse' : '' }} gap-6 sm:gap-8 items-start">
                        <!-- Date & Title -->
                        <div class="md:w-1/2 {{ $index % 2 === 1 ? 'md:pr-10 text-right' : 'md:pl-10' }} flex items-center justify-center md:justify-end md:items-end">
                            <div class="bg-white rounded-2xl p-6 border border-gold-light/30 shadow-lg relative z-10 w-full max-w-md">
                                @if($story->image_url)
                                <img src="{{ $story->image_url }}" alt="{{ $story->title }}" class="w-full h-48 object-cover rounded-xl mb-4" loading="lazy">
                                @endif
                                <div class="flex items-center gap-3 mb-3 {{ $index % 2 === 1 ? 'justify-end' : '' }}">
                                    <time class="w-16 h-16 rounded-full bg-gold/10 flex items-center justify-center flex-shrink-0" datetime="{{ $story->event_date->format('Y-m-d') }}" aria-label="Tahun {{ $story->event_date->format('Y') }}">
                                        <span class="font-serif text-2xl text-gold">{{ $story->event_date->format('Y') }}</span>
                                    </time>
                                    <h3 class="font-serif text-responsive-lg text-charcoal">{{ $story->title }}</h3>
                                </div>
                                @if($story->description)
                                <p class="text-charcoal-light text-responsive-sm">{{ $story->description }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Timeline dot (mobile) -->
                        <div class="md:hidden flex items-center justify-center">
                            <div class="w-4 h-4 rounded-full bg-gold border-4 border-white shadow-lg z-10" aria-hidden="true"></div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </div>
</section>