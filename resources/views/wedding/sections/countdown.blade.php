<!-- Countdown Section -->
<section id="countdown" aria-labelledby="countdown-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-charcoal text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $wedding->hero_image ?? $wedding->cover_image ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200' }}'); opacity: 0.15;"></div>
    
    <div class="relative max-w-4xl mx-auto text-center reveal">
        <div class="ornament-divider justify-center mb-8 text-gold" aria-hidden="true">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>

        <h2 id="countdown-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl mb-10">Menuju Hari Bahagia</h2>

        <div id="countdown" class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 mb-10" role="timer" aria-live="polite" aria-label="Countdown to wedding">
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 sm:p-8 border border-white/10 flex flex-col items-center">
                <div id="countdown-days" class="font-serif text-responsive-2xl md:text-responsive-3xl lg:text-responsive-4xl font-bold text-gold" aria-label="Days">000</div>
                <div class="text-gold-light text-xs sm:text-sm mt-2 tracking-wider uppercase">Hari</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 sm:p-8 border border-white/10 flex flex-col items-center">
                <div id="countdown-hours" class="font-serif text-responsive-2xl md:text-responsive-3xl lg:text-responsive-4xl font-bold text-gold" aria-label="Hours">00</div>
                <div class="text-gold-light text-xs sm:text-sm mt-2 tracking-wider uppercase">Jam</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 sm:p-8 border border-white/10 flex flex-col items-center">
                <div id="countdown-minutes" class="font-serif text-responsive-2xl md:text-responsive-3xl lg:text-responsive-4xl font-bold text-gold" aria-label="Minutes">00</div>
                <div class="text-gold-light text-xs sm:text-sm mt-2 tracking-wider uppercase">Menit</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 sm:p-8 border border-white/10 flex flex-col items-center">
                <div id="countdown-seconds" class="font-serif text-responsive-2xl md:text-responsive-3xl lg:text-responsive-4xl font-bold text-gold" aria-label="Seconds">00</div>
                <div class="text-gold-light text-xs sm:text-sm mt-2 tracking-wider uppercase">Detik</div>
            </div>
        </div>

        <p class="text-gold-light text-responsive-base">{{ $wedding->groom_name }} & {{ $wedding->bride_name }} akan mengikati ikatan suci pernikahan pada:</p>
        <time class="font-serif text-responsive-xl md:text-responsive-2xl text-gold mt-2 block" datetime="{{ $wedding->wedding_date->format('Y-m-d') }}">{{ $wedding->wedding_date->format('d F Y') }}</time>
    </div>
</section>