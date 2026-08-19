<!-- Couple Section -->
<section id="couple" aria-labelledby="couple-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 sm:mb-16 reveal">
            <div class="ornament-divider justify-center mb-6 text-gold" aria-hidden="true">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <h2 id="couple-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl text-charcoal mb-4">Mempelai</h2>
            @if($wedding->description)
            <p class="text-charcoal-light max-w-2xl mx-auto text-responsive-base">{{ $wedding->description }}</p>
            @endif
        </div>

        <div class="grid md:grid-cols-3 gap-8 lg:gap-12 items-center">
            <!-- Groom -->
            <div class="text-center reveal">
                <div class="relative w-56 h-56 md:w-64 md:h-64 lg:w-72 lg:h-72 mx-auto mb-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-gold/20 to-rose/20 rounded-full animate-float"></div>
                    <img 
                        src="{{ $wedding->hero_image ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?w=400' }}" 
                        alt="{{ $wedding->groom_name }}" 
                        class="relative w-full h-full object-cover rounded-full border-4 border-gold-light/50"
                        loading="lazy"
                    >
                </div>
                <h3 class="font-serif text-responsive-xl text-charcoal mb-2">{{ $wedding->groom_name }}</h3>
                <p class="text-gold font-medium mb-3">Putra dari</p>
                <p class="text-charcoal-light">{{ $wedding->groom_parents }}</p>
            </div>

            <!-- Ampersand -->
            <div class="hidden md:block md:col-span-1 lg:col-span-1 text-center my-8 lg:my-12">
                <div class="w-20 h-20 mx-auto rounded-full border-2 border-gold-light/50 flex items-center justify-center bg-cream animate-pulse-gold" aria-hidden="true">
                    <span class="font-serif text-3xl text-gold">&</span>
                </div>
            </div>

            <!-- Bride -->
            <div class="text-center reveal reveal-delay-1">
                <div class="relative w-56 h-56 md:w-64 md:h-64 lg:w-72 lg:h-72 mx-auto mb-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-rose/20 to-gold/20 rounded-full animate-float" style="animation-delay: 1.5s;"></div>
                    <img 
                        src="{{ $wedding->hero_image ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?w=400' }}" 
                        alt="{{ $wedding->bride_name }}" 
                        class="relative w-full h-full object-cover rounded-full border-4 border-gold-light/50"
                        loading="lazy"
                    >
                </div>
                <h3 class="font-serif text-responsive-xl text-charcoal mb-2">{{ $wedding->bride_name }}</h3>
                <p class="text-gold font-medium mb-3">Putri dari</p>
                <p class="text-charcoal-light">{{ $wedding->bride_parents }}</p>
            </div>
        </div>
    </div>
</section>