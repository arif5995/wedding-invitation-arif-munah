<!-- Gallery Section -->
<section id="gallery" aria-labelledby="gallery-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-cream">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10 sm:mb-12 reveal">
            <div class="ornament-divider justify-center mb-6 text-gold" aria-hidden="true">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <h2 id="gallery-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl text-charcoal mb-4">Galeri Kenangan</h2>
            <p class="text-charcoal-light max-w-2xl mx-auto text-responsive-base">Momen-momen indah yang kami simpan dalam hati</p>
        </div>

        @if($wedding->galleries->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4" id="gallery-grid" role="list">
            @foreach($wedding->galleries as $index => $gallery)
            <article class="group reveal reveal-delay-{{ min($index + 1, 6) }}" role="listitem">
                <div class="aspect-wedding overflow-hidden rounded-xl bg-charcoal/10">
                    <img 
                        src="{{ $gallery->image_url }}" 
                        alt="{{ $gallery->caption ?? 'Foto kenangan ' . ($index + 1) }}"
                        class="gallery-img w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        loading="lazy"
                        data-full="{{ $gallery->image_url }}"
                    >
                </div>
                @if($gallery->caption)
                <figcaption class="text-center text-sm text-charcoal-light mt-2">{{ $gallery->caption }}</figcaption>
                @endif
            </article>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 text-charcoal-light">
            <svg class="w-16 h-16 mx-auto mb-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-responsive-base">Belum ada foto di galeri.</p>
        </div>
        @endif
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="hidden fixed inset-0 z-50 bg-black/95 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Image gallery">
        <button id="lightbox-close" class="absolute top-4 right-4 z-10 p-2 bg-white/10 rounded-full hover:bg-white/20 transition-colors" aria-label="Tutup galeri">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <button id="lightbox-prev" class="absolute left-4 z-10 p-3 bg-white/10 rounded-full hover:bg-white/20 transition-colors hidden sm:block" aria-label="Foto sebelumnya">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button id="lightbox-next" class="absolute right-4 z-10 p-3 bg-white/10 rounded-full hover:bg-white/20 transition-colors hidden sm:block" aria-label="Foto selanjutnya">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        <figure>
            <img id="lightbox-img" src="" alt="" class="max-h-[85vh] max-w-[90vw] object-contain">
            <figcaption id="lightbox-caption" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/80 text-center max-w-2xl px-4 text-responsive-sm"></figcaption>
        </figure>
    </div>
</section>