<!-- Wishes / RSVP Section -->
<section id="wishes" aria-labelledby="wishes-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-cream">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10 sm:mb-12 reveal">
            <div class="ornament-divider justify-center mb-6 text-gold" aria-hidden="true">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <h2 id="wishes-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl text-charcoal mb-4">Ucapan & Doa</h2>
            <p class="text-charcoal-light max-w-2xl mx-auto text-responsive-base">Kiranya ucapan dan doa terbaik Anda untuk kami</p>
        </div>

        <!-- RSVP Form -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gold-light/30 mb-10 sm:mb-12 reveal">
            <form id="wish-form" class="space-y-6" novalidate>
                @csrf
                <div>
                    <label for="guest_name" class="form-label">Nama Lengkap <span class="text-red-500" aria-hidden="true">*</span></label>
                    <input type="text" id="guest_name" name="guest_name" required maxlength="100" class="form-input" placeholder="Masukkan nama Anda" aria-required="true">
                </div>

                <fieldset>
                    <legend class="form-label">Kehadiran <span class="text-red-500" aria-hidden="true">*</span></legend>
                    <div class="grid grid-cols-3 gap-3 sm:gap-4" role="radiogroup" aria-required="true">
                        @foreach(['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak Hadir', 'ragu' => 'Masih Ragu'] as $value => $label)
                        <label class="relative">
                            <input type="radio" name="attendance" value="{{ $value }}" required class="sr-only peer" {{ $loop->first ? 'checked' : '' }} aria-label="{{ $label }}">
                            <div class="px-4 py-3 border-2 border-gold-light/50 rounded-lg text-center cursor-pointer peer-checked:border-gold peer-checked:bg-gold/10 peer-checked:text-gold-dark transition-all focus-within:ring-2 focus-within:ring-gold focus-within:ring-offset-2">
                                {{ $label }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label for="message" class="form-label">Ucapan & Doa <span class="text-red-500" aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" required maxlength="500" rows="4" class="form-input resize-none" placeholder="Tulis ucapan dan doa Anda untuk kami..." aria-required="true"></textarea>
                    <p class="text-xs text-charcoal-light text-right mt-1"><span id="char-count">0</span>/500 karakter</p>
                </div>

                <button type="submit" class="btn btn-primary w-full py-4 focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2">
                    Kirim Ucapan
                </button>
            </form>
        </div>

        <!-- Wishes List -->
        <div class="reveal">
            <h3 class="font-serif text-responsive-xl text-charcoal mb-6 text-center">Ucapan Tamu</h3>
            <div id="wish-list" class="space-y-6" role="list" aria-label="Daftar ucapan tamu">
                <!-- Wishes loaded via JS -->
            </div>

            <div class="text-center mt-8" id="load-more-container">
                <button id="load-more-wishes" class="btn btn-secondary hidden">
                    Muat Lebih Banyak
                </button>
            </div>
        </div>
    </div>
</section>