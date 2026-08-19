<!-- Hero Section -->
<section id="hero" aria-labelledby="hero-heading" class="relative min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-20 bg-cream" style="background-image: url('{{ $wedding->hero_image ?? $wedding->cover_image ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200' }}'); background-attachment: fixed; background-position: center; background-size: cover;">
    <div class="absolute inset-0 bg-gradient-to-b from-cream via-cream/90 to-cream"></div>
    
    <div class="relative z-10 text-center max-w-4xl mx-auto reveal">
        <!-- Ornament Top -->
        <div class="ornament-divider justify-center mb-8 text-gold" aria-hidden="true">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>

        <p class="text-gold font-medium text-responsive-lg mb-4 tracking-wider">The Wedding of</p>
        
        <h2 id="hero-heading" class="font-serif text-responsive-3xl md:text-responsive-4xl lg:text-responsive-4xl text-charcoal mb-4 leading-tight tracking-wide">
            {{ $wedding->groom_name }} & {{ $wedding->bride_name }}
        </h2>

        <time class="font-serif text-responsive-xl md:text-responsive-2xl text-gold mb-12 font-medium" datetime="{{ $wedding->wedding_date->format('Y-m-d') }}">
            {{ $wedding->wedding_date->format('d F Y') }}
        </time>

        <!-- Ornament Bottom -->
        <div class="ornament-divider justify-center text-gold" aria-hidden="true">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>

        <!-- Guest Name -->
        <div class="mt-12 sm:mt-16 p-6 sm:p-8 bg-white/50 backdrop-blur-sm rounded-2xl border border-gold-light/30 max-w-md mx-auto reveal reveal-delay-1">
            <p class="text-gold font-medium mb-2">Kepada Yth.</p>
            <p id="guest-name" class="font-serif text-responsive-xl text-charcoal font-medium">Bapak/Ibu/Saudara/i</p>
        </div>
    </div>
</section>