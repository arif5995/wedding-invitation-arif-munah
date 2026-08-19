<!-- Cover / Opening -->
<section id="cover" class="fixed inset-0 z-50 flex items-center justify-center bg-cover bg-center bg-no-repeat transition-opacity duration-1000" style="background-image: url('{{ $wedding->cover_image ?? $wedding->hero_image ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200' }}');" aria-label="Halaman pembuka undangan">
    <div class="absolute inset-0 bg-gradient-to-b from-charcoal/60 via-charcoal/30 to-charcoal/60"></div>
    
    <div class="relative z-10 text-center px-4 sm:px-6 animate-fade-in">
        <!-- Ornament -->
        <div class="ornament-divider justify-center mb-8 text-gold" aria-hidden="true">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>

        <!-- Bride & Groom Names -->
        <h1 class="font-serif text-responsive-3xl md:text-responsive-4xl lg:text-responsive-4xl text-white mb-4 tracking-wide leading-tight">
            {{ $wedding->groom_name }} & {{ $wedding->bride_name }}
        </h1>

        <!-- Wedding Date -->
        <time class="text-gold-light text-responsive-base md:text-responsive-lg mb-10 font-light tracking-wider" datetime="{{ $wedding->wedding_date->format('Y-m-d') }}">
            {{ $wedding->wedding_date->format('d F Y') }}
        </time>

        <!-- Ornament -->
        <div class="ornament-divider justify-center mb-10 text-gold" aria-hidden="true">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>

        <!-- Open Button -->
        <button id="open-invitation" class="px-8 sm:px-10 py-3 sm:py-4 bg-white/10 backdrop-blur-sm border-2 border-gold/50 hover:bg-white/20 text-white font-medium text-responsive-base sm:text-lg rounded-full transition-all duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-charcoal/80" aria-label="Buka undangan pernikahan">
            Buka Undangan
        </button>

        <!-- Scroll hint -->
        <div class="mt-12 sm:mt-16 animate-float" aria-hidden="true">
            <svg class="w-8 h-8 mx-auto text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </div>
    </div>
</section>