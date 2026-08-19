<!-- Wedding Gifts Section -->
<section id="gifts" aria-labelledby="gifts-heading" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12 sm:mb-16 reveal">
            <div class="ornament-divider justify-center mb-6 text-gold" aria-hidden="true">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
            <h2 id="gifts-heading" class="font-serif text-responsive-2xl md:text-responsive-3xl text-charcoal mb-4">Wedding Gift</h2>
            <p class="text-charcoal-light max-w-2xl mx-auto text-responsive-base">Kehadiran Anda adalah hadiah terbaik, namun jika berkenan memberikan hadiah, kami sediakan informasi di bawah ini</p>
        </div>

        <div class="space-y-6">
            @foreach($wedding->weddingGifts as $index => $gift)
            <article class="bg-gold/5 border border-gold-light/30 rounded-2xl p-6 sm:p-8 reveal reveal-delay-{{ min($index + 1, 6) }} hover:border-gold/50 transition-all duration-300">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-3">
                            @if($gift->type === 'bank')
                            <span class="px-3 py-1 bg-gold/10 text-gold-dark text-sm font-medium rounded-full whitespace-nowrap" aria-label="Bank">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h15A2.25 2.25 0 0021 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                {{ $gift->bank_name }}
                            </span>
                            @elseif($gift->type === 'ewallet')
                            <span class="px-3 py-1 bg-rose/10 text-rose-dark text-sm font-medium rounded-full whitespace-nowrap" aria-label="E-Wallet">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                {{ $gift->bank_name }}
                            </span>
                            @endif
                        </div>
                        <dl class="grid grid-cols-2 gap-3 sm:gap-4 text-charcoal text-responsive-sm" role="list">
                            <dt class="text-sm text-charcoal-light">No. Rekening</dt>
                            <dd class="font-mono text-responsive-base font-medium break-all">{{ $gift->account_number }}</dd>
                            <dt class="text-sm text-charcoal-light">Atas Nama</dt>
                            <dd class="font-medium">{{ $gift->account_holder }}</dd>
                        </dl>
                    </div>
                    <button 
                        class="copy-account btn btn-primary whitespace-nowrap" 
                        data-account="{{ $gift->account_number }}"
                        aria-label="Salin nomor rekening {{ $gift->account_number }}"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                        Salin Nomor
                    </button>
                </div>
            </article>
            @endforeach
        </div>

        @if($wedding->weddingGifts->isEmpty())
        <div class="text-center py-12 text-charcoal-light">
            <svg class="w-16 h-16 mx-auto mb-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            <p class="text-responsive-base">Belum ada informasi hadiah.</p>
        </div>
        @endif
    </div>
</section>