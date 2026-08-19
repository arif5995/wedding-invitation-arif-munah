@extends('layouts.app')

@section('content')
    <!-- Opening / Cover -->
    @include('wedding.sections.cover')

    <!-- Main Content -->
    <main id="main-content" class="hidden" role="main">
        <!-- Hero Section -->
        @include('wedding.sections.hero')

        <!-- Couple Section -->
        @include('wedding.sections.couple')

        <!-- Countdown Section -->
        @include('wedding.sections.countdown')

        <!-- Events Section -->
        @include('wedding.sections.events')

        <!-- Love Story Section -->
        @include('wedding.sections.story')

        <!-- Gallery Section -->
        @include('wedding.sections.gallery')

        <!-- Wedding Gifts Section -->
        @include('wedding.sections.gifts')

        <!-- RSVP / Wishes Section -->
        @include('wedding.sections.wishes')

        <!-- Footer -->
        <footer class="py-12 px-4 text-center border-t border-gold-light/30" role="contentinfo">
            <p class="text-charcoal-light text-sm">
                Dengan memohon rahmat dan ridho Allah SWT<br>
                Kami mengundang Bapak/Ibu/Saudara/i untuk memberikan doa restu
            </p>
            <p class="text-gold font-serif text-lg mt-4">
                {{ $wedding->groom_name }} & {{ $wedding->bride_name }}
            </p>
        </footer>
    </main>

    <!-- Audio Player -->
    @if($wedding->music_url)
    <audio id="bg-music" loop preload="metadata">
        <source src="{{ $wedding->music_url }}" type="audio/mpeg">
    </audio>
    <button id="music-toggle" class="fixed bottom-6 right-6 z-50 p-3 bg-white/90 backdrop-blur-sm rounded-full shadow-lg border border-gold-light/50 hover:bg-white transition-all duration-300" aria-label="Putar/Pause musik" aria-pressed="false">
        <svg id="music-icon-play" class="w-6 h-6 text-gold" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
        <svg id="music-icon-pause" class="w-6 h-6 text-gold hidden" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
    </button>
    @endif

    <!-- Share Button -->
    <button id="share-btn" class="fixed bottom-6 left-6 z-50 p-3 bg-white/90 backdrop-blur-sm rounded-full shadow-lg border border-gold-light/50 hover:bg-white transition-all duration-300" aria-label="Bagikan undangan">
        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
    </button>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 left-6 z-50" aria-live="polite" aria-atomic="true"></div>
@endsection

@push('scripts')
<script>
    // Utility functions
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.role = 'alert';
        toast.textContent = message;
        
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // Guest name from query parameter
    document.addEventListener('DOMContentLoaded', () => {
        const guestName = new URLSearchParams(window.location.search).get('to');
        const guestNameEl = document.getElementById('guest-name');
        if (guestNameEl) {
            guestNameEl.textContent = guestName ? decodeURIComponent(guestName) : 'Bapak/Ibu/Saudara/i';
        }
    });

    // Opening cover animation
    const cover = document.getElementById('cover');
    const mainContent = document.getElementById('main-content');
    const openBtn = document.getElementById('open-invitation');

    if (openBtn && cover && mainContent) {
        openBtn.addEventListener('click', () => {
            cover.classList.add('opacity-0', 'pointer-events-none');
            cover.addEventListener('transitionend', () => {
                cover.classList.add('hidden');
                mainContent.classList.remove('hidden');
                // Trigger scroll animations
                document.querySelectorAll('.reveal').forEach(el => {
                    el.classList.add('visible');
                });
                // Play music
                const music = document.getElementById('bg-music');
                if (music) {
                    music.play().catch(() => {});
                    document.getElementById('music-icon-play')?.classList.add('hidden');
                    document.getElementById('music-icon-pause')?.classList.remove('hidden');
                    document.getElementById('music-toggle')?.setAttribute('aria-pressed', 'true');
                }
            }, { once: true });
        });

        // Keyboard support for open button
        openBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openBtn.click();
            }
        });
    }

    // Music toggle
    const musicToggle = document.getElementById('music-toggle');
    const music = document.getElementById('bg-music');
    if (musicToggle && music) {
        musicToggle.addEventListener('click', () => {
            if (music.paused) {
                music.play();
                document.getElementById('music-icon-play')?.classList.add('hidden');
                document.getElementById('music-icon-pause')?.classList.remove('hidden');
                musicToggle.setAttribute('aria-pressed', 'true');
            } else {
                music.pause();
                document.getElementById('music-icon-play')?.classList.remove('hidden');
                document.getElementById('music-icon-pause')?.classList.add('hidden');
                musicToggle.setAttribute('aria-pressed', 'false');
            }
        });

        // Keyboard support
        musicToggle.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                musicToggle.click();
            }
        });
    }

    // Share functionality
    const shareBtn = document.getElementById('share-btn');
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            const url = window.location.href;
            const text = `Undangan Pernikahan {{ $wedding->groom_name }} & {{ $wedding->bride_name }}`;
            
            if (navigator.share) {
                try {
                    await navigator.share({ title: text, text, url });
                    return;
                } catch (e) {}
            }
            
            // Fallback: copy to clipboard
            try {
                await navigator.clipboard.writeText(url);
                showToast('Link undangan telah disalin!', 'success');
            } catch (e) {
                showToast('Gagal menyalin link', 'error');
            }
        });

        // Keyboard support
        shareBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                shareBtn.click();
            }
        });
    }

    // WhatsApp share
    const whatsappShare = document.getElementById('whatsapp-share');
    if (whatsappShare) {
        whatsappShare.addEventListener('click', (e) => {
            e.preventDefault();
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(`Undangan Pernikahan {{ $wedding->groom_name }} & {{ $wedding->bride_name }}`);
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
        });
    }

    // Countdown timer
    function updateCountdown() {
        const weddingDate = new Date('{{ $wedding->wedding_date->format('Y-m-d') }}').getTime();
        const now = new Date().getTime();
        const distance = weddingDate - now;

        if (distance < 0) {
            const countdownEl = document.getElementById('countdown');
            if (countdownEl) {
                countdownEl.innerHTML = '<p class="text-center text-gold font-serif text-2xl" aria-live="polite">Acara telah berlangsung</p>';
            }
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById('countdown-days')?.textContent = String(days).padStart(3, '0');
        document.getElementById('countdown-hours')?.textContent = String(hours).padStart(2, '0');
        document.getElementById('countdown-minutes')?.textContent = String(minutes).padStart(2, '0');
        document.getElementById('countdown-seconds')?.textContent = String(seconds).padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    // Scroll reveal with IntersectionObserver
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Unobserve after animation to improve performance
                observer.unobserve(entry.target);
            }
        });
    }, { 
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Gallery lightbox
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');
    const lightboxPrev = document.getElementById('lightbox-prev');
    const lightboxNext = document.getElementById('lightbox-next');
    let currentLightboxIndex = 0;
    const galleryImages = document.querySelectorAll('.gallery-img');

    function openLightbox(index) {
        currentLightboxIndex = index;
        updateLightbox();
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
        lightboxClose?.focus();
    }

    function updateLightbox() {
        const img = galleryImages[currentLightboxIndex];
        lightboxImg.src = img.dataset.full || img.src;
        lightboxImg.alt = img.alt || '';
        lightboxCaption.textContent = img.alt || '';
    }

    function closeLightbox() {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function prevLightbox() {
        currentLightboxIndex = (currentLightboxIndex - 1 + galleryImages.length) % galleryImages.length;
        updateLightbox();
    }

    function nextLightbox() {
        currentLightboxIndex = (currentLightboxIndex + 1) % galleryImages.length;
        updateLightbox();
    }

    galleryImages.forEach((img, index) => {
        img.addEventListener('click', () => openLightbox(index));
        // Keyboard support
        img.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(index);
            }
        });
        // Make images focusable
        img.setAttribute('tabindex', '0');
        img.setAttribute('role', 'button');
        img.setAttribute('aria-label', `View full size: ${img.alt || 'Image ' + (index + 1)}`);
    });

    lightboxClose?.addEventListener('click', closeLightbox);
    lightboxPrev?.addEventListener('click', prevLightbox);
    lightboxNext?.addEventListener('click', nextLightbox);

    lightbox?.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // Keyboard navigation for lightbox
    document.addEventListener('keydown', (e) => {
        if (!lightbox?.classList.contains('hidden')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') prevLightbox();
            if (e.key === 'ArrowRight') nextLightbox();
        }
    });

    // Touch swipe for mobile
    let touchStartX = 0;
    lightbox?.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
    }, { passive: true });
    
    lightbox?.addEventListener('touchend', (e) => {
        const touchEndX = e.changedTouches[0].clientX;
        const diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
            if (diff > 0) nextLightbox();
            else prevLightbox();
        }
    });

    // Copy account number
    document.querySelectorAll('.copy-account').forEach(btn => {
        btn.addEventListener('click', () => {
            const text = btn.dataset.account;
            navigator.clipboard.writeText(text).then(() => {
                const original = btn.textContent;
                btn.textContent = 'Tersalin!';
                btn.classList.add('bg-green-500', 'text-white');
                setTimeout(() => {
                    btn.textContent = original;
                    btn.classList.remove('bg-green-500', 'text-white');
                }, 2000);
            });
        });
    });

    // Wishes form
    const wishForm = document.getElementById('wish-form');
    const wishList = document.getElementById('wish-list');
    const loadMoreBtn = document.getElementById('load-more-wishes');
    let currentPage = 1;
    let isLoading = false;

    async function loadWishes(page = 1) {
        if (isLoading) return;
        isLoading = true;
        
        if (loadMoreBtn) {
            loadMoreBtn.disabled = true;
            loadMoreBtn.textContent = 'Memuat...';
        }

        try {
            const response = await fetch(`/api/{{ $wedding->slug }}/wishes?page=${page}&per_page=10`);
            const data = await response.json();
            
            if (page === 1) {
                wishList.innerHTML = '';
            }
            
            data.data.forEach(wish => {
                const el = document.createElement('div');
                el.className = 'bg-white/50 backdrop-blur-sm rounded-xl p-6 border border-gold-light/30 reveal';
                el.innerHTML = `
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full bg-gold/20 flex items-center justify-center" aria-hidden="true">
                            <span class="text-gold font-medium">${escapeHtml(wish.guest_name).charAt(0).toUpperCase()}</span>
                        </div>
                        <div>
                            <p class="font-medium text-charcoal">${escapeHtml(wish.guest_name)}</p>
                            <span class="text-xs px-2 py-1 rounded-full ${getAttendanceClass(wish.attendance)}" aria-label="Kehadiran: ${getAttendanceLabel(wish.attendance)}">
                                ${getAttendanceLabel(wish.attendance)}
                            </span>
                        </div>
                    </div>
                    <p class="text-charcoal-light whitespace-pre-wrap">${escapeHtml(wish.message)}</p>
                `;
                wishList.appendChild(el);
                // Trigger reveal
                setTimeout(() => el.classList.add('visible'), 50);
            });

            if (data.current_page >= data.last_page) {
                loadMoreBtn?.classList.add('hidden');
            } else {
                loadMoreBtn?.classList.remove('hidden');
                currentPage = data.current_page + 1;
            }
        } catch (e) {
            console.error('Failed to load wishes:', e);
            showToast('Gagal memuat ucapan', 'error');
        } finally {
            isLoading = false;
            if (loadMoreBtn) {
                loadMoreBtn.disabled = false;
                loadMoreBtn.textContent = 'Muat Lebih Banyak';
            }
        }
    }

    function getAttendanceClass(attendance) {
        switch (attendance) {
            case 'hadir': return 'badge badge-green';
            case 'tidak_hadir': return 'badge badge-red';
            default: return 'badge badge-yellow';
        }
    }

    function getAttendanceLabel(attendance) {
        switch (attendance) {
            case 'hadir': return 'Hadir';
            case 'tidak_hadir': return 'Tidak Hadir';
            default: return 'Masih Ragu';
        }
    }

    if (wishForm) {
        wishForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(wishForm);
            const data = Object.fromEntries(formData);
            
            const submitBtn = wishForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim...';

            try {
                const response = await fetch(`/api/{{ $wedding->slug }}/wishes`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(data),
                });

                const result = await response.json();

                if (result.success) {
                    wishForm.reset();
                    showToast(result.message, 'success');
                    loadWishes(1);
                } else {
                    const errors = result.errors ? Object.values(result.errors).flat().join(', ') : 'Gagal mengirim ucapan';
                    showToast('Error: ' + errors, 'error');
                }
            } catch (e) {
                showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim Ucapan';
            }
        });
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => loadWishes(currentPage));
    }

    // Character counter for message textarea
    const messageInput = document.getElementById('message');
    const charCount = document.getElementById('char-count');
    if (messageInput && charCount) {
        messageInput.addEventListener('input', () => {
            charCount.textContent = messageInput.value.length;
            if (messageInput.value.length > 450) {
                charCount.classList.add('text-red-500');
            } else {
                charCount.classList.remove('text-red-500');
            }
        });
    }

    // Image lazy loading enhancement
    document.querySelectorAll('img[loading="lazy"]').forEach(img => {
        img.addEventListener('load', () => {
            img.classList.add('loaded');
        });
        img.addEventListener('error', () => {
            img.classList.add('loaded');
            // Optionally show placeholder
            img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmN2YyIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJzYW5zLXNlcmlmIiBmb250LXNpemU9IjE0IiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIj5JbWFnZSBub3QgZm91bmQ8L3RleHQ+PC9zdmc+';
        });
    });

    // Initial load
    loadWishes(1);
</script>
@endpush