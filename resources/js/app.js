document.addEventListener('DOMContentLoaded', () => {
    initInteractiveSpotlight();
    initScrollReveal();
    initNavbarScroll();
    initMobileMenu();
    initDivisionInteractions();
    initProkerFilters();
    initAspirationForm();
    initAspirationLikes();
    initBackToTop();
    initMarsAudioPlayer();
    initImageLightbox();
    initWavingFlag();
});

/**
 * 1. Smooth Interactive Cursor Spotlight for Modern Cards
 */
function initInteractiveSpotlight() {
    const spotlightCards = document.querySelectorAll('.spotlight-card, .glass-card');
    
    spotlightCards.forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });
}

/**
 * 2. Scroll Reveal Animations with Natural Stagger ("Setiap di turunin muncul")
 */
function initScrollReveal() {
    const revealElements = document.querySelectorAll(
        '.reveal-on-scroll, .reveal-init, .kema-card, .kema-subcard, .org-tier-section'
    );
    if (!revealElements.length) return;

    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const delay = parseInt(el.getAttribute('data-delay') || '0', 10);
                    setTimeout(() => {
                        el.classList.add('reveal-visible');
                    }, delay);
                    observer.unobserve(el);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
    );

    revealElements.forEach((el, index) => {
        el.classList.add('reveal-on-scroll');
        if (!el.hasAttribute('data-delay')) {
            const delay = (index % 4) * 90;
            el.setAttribute('data-delay', delay.toString());
        }
        revealObserver.observe(el);
    });
}

/**
 * 3. Sticky Navbar Scroll & Active Link Spy
 */
function initNavbarScroll() {
    const navbar = document.getElementById('mainNav');
    if (!navbar) return;

    window.addEventListener('scroll', () => {
        const scrollY = window.pageYOffset;
        if (scrollY > 40) {
            navbar.classList.add('shadow-2xl', 'shadow-blue-950/40', 'backdrop-blur-2xl');
        } else {
            navbar.classList.remove('shadow-2xl', 'shadow-blue-950/40', 'backdrop-blur-2xl');
        }
    });
}

/**
 * 4. Mobile Navigation Menu Toggle
 */
function initMobileMenu() {
    const toggleBtn = document.getElementById('mobileMenuToggle');
    const menu = document.getElementById('mobileMenu');
    const menuLinks = document.querySelectorAll('.mobile-nav-link');

    if (!toggleBtn || !menu) return;

    toggleBtn.addEventListener('click', () => {
        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
            document.body.style.overflow = '';
        }
    });

    menuLinks.forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
            document.body.style.overflow = '';
        });
    });
}

/**
 * 5. Division Filter Tabs
 */
function initDivisionInteractions() {
    const divisionButtons = document.querySelectorAll('.division-tab-btn');
    const divisionCards = document.querySelectorAll('.division-card');

    divisionButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-division-filter');

            divisionButtons.forEach((b) => {
                b.classList.remove('bg-emerald-500', 'text-slate-950', 'shadow-lg', 'shadow-emerald-500/25');
                b.classList.add('bg-white/[0.04]', 'text-slate-300', 'hover:bg-white/[0.08]', 'border-white/10');
            });
            btn.classList.add('bg-emerald-500', 'text-slate-950', 'shadow-lg', 'shadow-emerald-500/25');
            btn.classList.remove('bg-white/[0.04]', 'text-slate-300', 'hover:bg-white/[0.08]');

            divisionCards.forEach((card) => {
                const cardDiv = card.getAttribute('data-division-id');
                if (target === 'all' || cardDiv === target) {
                    card.style.display = 'flex';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 40);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(8px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 200);
                }
            });
        });
    });
}

/**
 * 6. Program Kerja Filters (Status & Search)
 */
function initProkerFilters() {
    const searchInput = document.getElementById('prokerSearchInput');
    const statusFilterBtns = document.querySelectorAll('.proker-status-filter');
    const prokerCards = document.querySelectorAll('.proker-item-card');
    const noResultsMsg = document.getElementById('prokerNoResults');
    const countDisplay = document.getElementById('prokerCountDisplay');

    let currentStatus = 'all';
    let searchQuery = '';

    function filterCards() {
        let visibleCount = 0;

        prokerCards.forEach((card) => {
            const cardStatus = card.getAttribute('data-status').toLowerCase();
            const cardTitle = card.getAttribute('data-title').toLowerCase();
            const cardDesc = card.getAttribute('data-desc').toLowerCase();
            const cardDiv = card.getAttribute('data-div').toLowerCase();

            const matchesStatus = currentStatus === 'all' || cardStatus === currentStatus;
            const matchesSearch =
                searchQuery === '' ||
                cardTitle.includes(searchQuery) ||
                cardDesc.includes(searchQuery) ||
                cardDiv.includes(searchQuery);

            if (matchesStatus && matchesSearch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countDisplay) {
            countDisplay.textContent = visibleCount;
        }

        if (noResultsMsg) {
            noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase().trim();
            filterCards();
        });
    }

    statusFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            currentStatus = btn.getAttribute('data-status-val');

            statusFilterBtns.forEach((b) => {
                b.classList.remove('bg-emerald-500', 'text-slate-950', 'shadow-md');
                b.classList.add('bg-white/[0.04]', 'text-slate-300', 'border-white/10');
            });
            btn.classList.add('bg-emerald-500', 'text-slate-950', 'shadow-md');
            btn.classList.remove('bg-white/[0.04]', 'text-slate-300');

            filterCards();
        });
    });
}

/**
 * 7. Aspirasi Form Submission via AJAX (No Reload)
 */
function initAspirationForm() {
    const form = document.getElementById('aspirationForm');
    if (!form) return;

    const anonCheckbox = document.getElementById('isAnonymousCheckbox');
    const nameInputGroup = document.getElementById('nameInputGroup');
    const submitBtn = document.getElementById('aspirationSubmitBtn');

    if (anonCheckbox && nameInputGroup) {
        anonCheckbox.addEventListener('change', () => {
            if (anonCheckbox.checked) {
                nameInputGroup.style.opacity = '0.35';
                nameInputGroup.querySelector('input').disabled = true;
                nameInputGroup.querySelector('input').value = '';
            } else {
                nameInputGroup.style.opacity = '1';
                nameInputGroup.querySelector('input').disabled = false;
            }
        });
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin h-5 w-5 text-slate-950 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg> Menyimpan Aspirasi...
        `;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
            });

            const data = await response.json();

            if (response.ok && data.success) {
                showToast(data.message, 'success');
                form.reset();
                if (anonCheckbox && nameInputGroup) {
                    nameInputGroup.style.opacity = '1';
                    nameInputGroup.querySelector('input').disabled = false;
                }

                // Add to live feed
                appendAspirationCard(data.data);
            } else {
                const errorMsg = data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Gagal mengirim aspirasi');
                showToast(errorMsg, 'error');
            }
        } catch (error) {
            showToast('Terjadi kendala jaringan. Silakan periksa koneksi Anda.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    });
}

/**
 * 8. Real-time Aspirasi Upvote / Likes
 */
function initAspirationLikes() {
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.aspiration-like-btn');
        if (!btn) return;

        const aspirationId = btn.getAttribute('data-id');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const countSpan = btn.querySelector('.like-count');

        btn.disabled = true;
        btn.classList.add('scale-110');

        try {
            const response = await fetch(`/aspirations/${aspirationId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    Accept: 'application/json',
                },
            });

            const result = await response.json();
            if (result.success) {
                countSpan.textContent = result.likes_count;
                btn.classList.add('text-rose-400', 'bg-rose-500/15', 'border-rose-500/40');
                btn.classList.remove('text-slate-400', 'bg-white/[0.04]');
                showToast('Terima kasih! Suara Anda telah tercatat.', 'success');
            }
        } catch (error) {
            console.error('Like error:', error);
        } finally {
            setTimeout(() => {
                btn.classList.remove('scale-110');
            }, 300);
        }
    });
}

/**
 * Append newly created aspiration to feed
 */
function appendAspirationCard(aspiration) {
    const container = document.getElementById('aspirationsList');
    if (!container) return;

    const noAspMsg = document.getElementById('noAspirationsMsg');
    if (noAspMsg) noAspMsg.style.display = 'none';

    const card = document.createElement('div');
    card.className = 'glass-card p-6 rounded-2xl relative overflow-hidden border border-emerald-500/30 shadow-xl';

    card.innerHTML = `
        <div class="flex items-start justify-between gap-4 mb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 font-bold">
                    ${aspiration.is_anonymous ? '?' : aspiration.display_name.charAt(0).toUpperCase()}
                </div>
                <div>
                    <h4 class="font-bold text-white text-base">${aspiration.display_name}</h4>
                    <p class="text-xs text-slate-400">${aspiration.study_program} • ${aspiration.created_at_human}</p>
                </div>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 font-medium">
                ${aspiration.category}
            </span>
        </div>
        <p class="text-slate-200 text-sm leading-relaxed mb-4 whitespace-pre-line">${aspiration.message}</p>
        <div class="flex items-center justify-between pt-3 border-t border-white/[0.07]">
            <span class="inline-flex items-center gap-1.5 text-xs text-emerald-400 bg-emerald-950/40 px-3 py-1 rounded-full border border-emerald-800/40">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Status: Diterima
            </span>
            <button type="button" class="aspiration-like-btn text-xs inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-white/10 bg-white/[0.04] text-slate-300 hover:text-rose-400 hover:border-rose-500/40 transition" data-id="${aspiration.id}">
                <svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span class="like-count">0</span> Dukungan
            </button>
        </div>
    `;

    container.prepend(card);
}

/**
 * 9. Back to top button
 */
function initBackToTop() {
    const btn = document.getElementById('backToTopBtn');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 400) {
            btn.classList.remove('opacity-0', 'pointer-events-none');
            btn.classList.add('opacity-100', 'pointer-events-auto');
        } else {
            btn.classList.add('opacity-0', 'pointer-events-none');
            btn.classList.remove('opacity-100', 'pointer-events-auto');
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * 10. Mars HIMADIKOM Audio Player with Live Waveform Equalizer
 */
function initMarsAudioPlayer() {
    const audio = document.getElementById('marsAudio');
    const playBtn = document.getElementById('marsPlayBtn');
    if (!audio || !playBtn) return;

    const playIcon = document.getElementById('marsPlayIcon');
    const pauseIcon = document.getElementById('marsPauseIcon');
    const progressBar = document.getElementById('marsProgressBar');
    const progressFill = document.getElementById('marsProgressFill');
    const currentTimeSpan = document.getElementById('marsCurrentTime');
    const durationSpan = document.getElementById('marsDuration');
    const equalizer = document.getElementById('marsEqualizer');
    const vinylDisc = document.getElementById('marsVinylDisc');
    const volumeSlider = document.getElementById('marsVolumeSlider');

    function formatTime(seconds) {
        if (isNaN(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }

    function updatePlayState(isPlaying) {
        if (isPlaying) {
            if (playIcon) playIcon.classList.add('hidden');
            if (pauseIcon) pauseIcon.classList.remove('hidden');
            if (equalizer) equalizer.classList.add('is-playing');
            if (vinylDisc) vinylDisc.classList.add('is-playing');
            playBtn.classList.add('ring-4', 'ring-emerald-500/30', 'scale-105');
        } else {
            if (playIcon) playIcon.classList.remove('hidden');
            if (pauseIcon) pauseIcon.classList.add('hidden');
            if (equalizer) equalizer.classList.remove('is-playing');
            if (vinylDisc) vinylDisc.classList.remove('is-playing');
            playBtn.classList.remove('ring-4', 'ring-emerald-500/30', 'scale-105');
        }
    }

    playBtn.addEventListener('click', () => {
        if (audio.paused) {
            audio.play().then(() => {
                updatePlayState(true);
            }).catch((err) => {
                console.error('Audio play error:', err);
                showToast('Klik kembali tombol play untuk memutar audio.', 'error');
            });
        } else {
            audio.pause();
            updatePlayState(false);
        }
    });

    const setDuration = () => {
        if (durationSpan && audio.duration && !isNaN(audio.duration)) {
            durationSpan.textContent = formatTime(audio.duration);
        }
    };

    audio.addEventListener('loadedmetadata', setDuration);
    audio.addEventListener('durationchange', setDuration);
    audio.addEventListener('canplay', setDuration);
    if (audio.readyState >= 1) {
        setDuration();
    }

    audio.addEventListener('timeupdate', () => {
        if (audio.duration && !isNaN(audio.duration)) {
            const percent = (audio.currentTime / audio.duration) * 100;
            if (progressFill) progressFill.style.width = `${percent}%`;
            if (currentTimeSpan) currentTimeSpan.textContent = formatTime(audio.currentTime);
            if (durationSpan && (durationSpan.textContent === '--:--' || durationSpan.textContent === '0:00')) {
                durationSpan.textContent = formatTime(audio.duration);
            }
        }
    });

    audio.addEventListener('ended', () => {
        updatePlayState(false);
        if (progressFill) progressFill.style.width = '0%';
        if (currentTimeSpan) currentTimeSpan.textContent = '0:00';
    });

    if (progressBar) {
        progressBar.addEventListener('click', (e) => {
            const rect = progressBar.getBoundingClientRect();
            const clickPos = (e.clientX - rect.left) / rect.width;
            if (audio.duration) {
                audio.currentTime = clickPos * audio.duration;
            }
        });
    }

    if (volumeSlider) {
        volumeSlider.addEventListener('input', (e) => {
            audio.volume = parseFloat(e.target.value);
        });
    }
}

/**
 * 11. Image Lightbox Modal with Animated Waving Flag Support
 */
let lightboxFlagInstance = null;

function initImageLightbox() {
    const lightboxTriggers = document.querySelectorAll('[data-lightbox-src]');
    if (!lightboxTriggers.length) return;

    let modal = document.getElementById('lightboxModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'lightboxModal';
        modal.className = 'fixed inset-0 z-50 hidden bg-black/95 backdrop-blur-md items-center justify-center p-4 transition-opacity duration-300';
        modal.innerHTML = `
            <div class="relative max-w-4xl w-full flex flex-col items-center">
                <button type="button" id="closeLightboxBtn" class="absolute -top-12 right-0 text-white/70 hover:text-white p-2 text-2xl font-bold transition">
                    &times;
                </button>
                <div class="relative rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-[#090E18] max-h-[85vh] w-full flex flex-col items-center justify-center p-4">
                    <!-- Standard Photo Display -->
                    <img id="lightboxImg" src="" alt="Pratinjau Foto" class="max-h-[75vh] w-auto object-contain">

                    <!-- Interactive Animated Waving Flag Canvas Display -->
                    <div id="lightboxFlagWrapper" class="hidden flex flex-col items-center w-full">
                        <canvas id="lightboxFlagCanvas" width="760" height="540" class="max-h-[65vh] w-auto object-contain filter drop-shadow-[0_16px_36px_rgba(0,0,0,0.8)]"></canvas>
                        <div class="flex flex-wrap items-center justify-center gap-3 mt-4">
                            <button type="button" id="lightboxWindGustBtn" class="px-4 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/40 text-emerald-300 text-xs font-bold transition flex items-center gap-1.5 active:scale-95">
                                <span>💨 Tiup Angin Kencang</span>
                            </button>
                            <button type="button" id="lightboxTogglePlayBtn" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition flex items-center gap-1.5 active:scale-95">
                                <span id="lightboxPlayIcon">⏸️</span>
                                <span id="lightboxPlayText">Jeda Animasi</span>
                            </button>
                        </div>
                    </div>
                </div>
                <p id="lightboxCaption" class="mt-3 text-sm text-slate-300 text-center font-medium"></p>
            </div>
        `;
        document.body.appendChild(modal);

        const closeBtn = document.getElementById('closeLightboxBtn');
        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (lightboxFlagInstance) {
                lightboxFlagInstance.stop();
            }
        };

        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Lightbox wind controls
        const lbGustBtn = document.getElementById('lightboxWindGustBtn');
        if (lbGustBtn) {
            lbGustBtn.addEventListener('click', () => {
                if (lightboxFlagInstance) {
                    lightboxFlagInstance.gust(2.8);
                }
            });
        }

        const lbToggleBtn = document.getElementById('lightboxTogglePlayBtn');
        const lbPlayIcon = document.getElementById('lightboxPlayIcon');
        const lbPlayText = document.getElementById('lightboxPlayText');
        if (lbToggleBtn) {
            lbToggleBtn.addEventListener('click', () => {
                if (lightboxFlagInstance) {
                    const isRunning = lightboxFlagInstance.toggle();
                    lbPlayIcon.textContent = isRunning ? '⏸️' : '▶️';
                    lbPlayText.textContent = isRunning ? 'Jeda Animasi' : 'Kibarkan Bendera';
                }
            });
        }
    }

    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxFlagWrapper = document.getElementById('lightboxFlagWrapper');
    const lightboxFlagCanvas = document.getElementById('lightboxFlagCanvas');

    lightboxTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const src = trigger.getAttribute('data-lightbox-src');
            const caption = trigger.getAttribute('data-lightbox-caption') || '';
            const isFlag = trigger.getAttribute('data-lightbox-flag') === 'true';

            if (lightboxCaption) lightboxCaption.textContent = caption;

            if (isFlag && lightboxFlagCanvas) {
                if (lightboxImg) lightboxImg.classList.add('hidden');
                if (lightboxFlagWrapper) {
                    lightboxFlagWrapper.classList.remove('hidden');
                    lightboxFlagWrapper.classList.add('flex');
                }

                if (!lightboxFlagInstance) {
                    lightboxFlagInstance = new WavingFlag(lightboxFlagCanvas, src, {
                        pole: true,
                        amplitude: 20,
                        speed: 0.0038,
                    });
                } else {
                    lightboxFlagInstance.start();
                }
            } else {
                if (lightboxFlagWrapper) {
                    lightboxFlagWrapper.classList.add('hidden');
                    lightboxFlagWrapper.classList.remove('flex');
                }
                if (lightboxImg) {
                    lightboxImg.classList.remove('hidden');
                    lightboxImg.src = src;
                }
                if (lightboxFlagInstance) {
                    lightboxFlagInstance.stop();
                }
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });
}

/**
 * 12. Realistic 3D Canvas Waving Flag Simulation Class
 */
class WavingFlag {
    constructor(canvas, imageSrc, options = {}) {
        this.canvas = canvas;
        this.ctx = canvas.getContext('2d');
        this.image = new Image();
        this.image.crossOrigin = 'anonymous';
        this.image.src = imageSrc;
        this.options = Object.assign({
            pole: true,
            amplitude: 16,
            speed: 0.0036,
            wavelength: 0.022,
            shading: 0.44,
            slices: 2,
        }, options);

        this.time = 0;
        this.animId = null;
        this.isLoaded = false;
        this.isRunning = false;
        this.windGust = 1.0;
        this.targetWindGust = 1.0;

        this.image.onload = () => {
            this.isLoaded = true;
            this.start();
        };

        // Interactive wind gusts on mouse hover
        this.canvas.addEventListener('mousemove', (e) => {
            const rect = this.canvas.getBoundingClientRect();
            const relX = (e.clientX - rect.left) / rect.width;
            this.targetWindGust = 1.0 + relX * 1.6;
        });

        this.canvas.addEventListener('mouseleave', () => {
            this.targetWindGust = 1.0;
        });
    }

    gust(strength = 2.4) {
        this.targetWindGust = strength;
        setTimeout(() => {
            this.targetWindGust = 1.0;
        }, 1800);
    }

    start() {
        if (!this.isRunning) {
            this.isRunning = true;
            this.lastFrame = performance.now();
            this.render = this.render.bind(this);
            this.animId = requestAnimationFrame(this.render);
        }
    }

    stop() {
        if (this.isRunning) {
            this.isRunning = false;
            if (this.animId) {
                cancelAnimationFrame(this.animId);
                this.animId = null;
            }
        }
    }

    toggle() {
        if (this.isRunning) {
            this.stop();
            return false;
        } else {
            this.start();
            return true;
        }
    }

    render(now) {
        if (!this.isRunning) return;

        const delta = Math.min(now - (this.lastFrame || now), 50);
        this.lastFrame = now;

        // Smooth gust response
        this.windGust += (this.targetWindGust - this.windGust) * 0.06;
        this.time += delta * this.options.speed * this.windGust;

        const ctx = this.ctx;
        const w = this.canvas.width;
        const h = this.canvas.height;
        ctx.clearRect(0, 0, w, h);

        if (!this.isLoaded) {
            this.animId = requestAnimationFrame(this.render);
            return;
        }

        const poleWidth = this.options.pole ? 10 : 0;
        const flagX = poleWidth + 6;
        const flagWidth = w - flagX - 18;
        const flagHeight = h - 36;
        const flagY = 22;

        const imgW = this.image.naturalWidth;
        const imgH = this.image.naturalHeight;
        const sliceWidth = this.options.slices;
        const numSlices = Math.ceil(flagWidth / sliceWidth);

        const currentAmp = this.options.amplitude * this.windGust;

        // Soft ground shadow under flag
        ctx.save();
        ctx.beginPath();
        ctx.ellipse(flagX + flagWidth * 0.48, h - 8, flagWidth * 0.46, 6, 0, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(0, 0, 0, 0.4)';
        ctx.filter = 'blur(6px)';
        ctx.fill();
        ctx.restore();

        // Render wavy cloth slices
        for (let i = 0; i < numSlices; i++) {
            const x = i * sliceWidth;
            const progress = x / flagWidth; // 0.0 (anchored at pole) to 1.0 (free tip)

            // Quadratic amplitude growth away from pole
            const ampProgress = Math.pow(progress, 1.25);

            // Primary harmonic wave
            const phase1 = x * this.options.wavelength - this.time * 2.8;
            const wave1 = Math.sin(phase1) * currentAmp * ampProgress;

            // Secondary fluttering ripple
            const phase2 = x * (this.options.wavelength * 2.2) - this.time * 4.6 + 0.8;
            const wave2 = Math.sin(phase2) * (currentAmp * 0.35) * ampProgress;

            const offsetY = wave1 + wave2;

            // Horizontal contraction as flag wrinkles
            const contraction = (1 - Math.cos(phase1)) * (ampProgress * 5.0);
            const drawX = flagX + x - contraction;

            // Source rectangle from texture
            const sx = (x / flagWidth) * imgW;
            const sw = (sliceWidth / flagWidth) * imgW;
            const sy = 0;
            const sh = imgH;

            // Vertical perspective scale from slope
            const slope = Math.cos(phase1) * (currentAmp * this.options.wavelength * ampProgress);
            const heightFactor = Math.cos(Math.atan(slope));
            const drawH = flagHeight * heightFactor;
            const drawY = flagY + offsetY + (flagHeight - drawH) * 0.5;

            // Draw strip
            ctx.drawImage(
                this.image,
                sx, sy, Math.max(sw, 1), sh,
                drawX, drawY, sliceWidth + 0.6, drawH
            );

            // Shading & Highlights based on surface normal slope
            const light = slope * this.options.shading * this.windGust;
            if (light > 0) {
                const alpha = Math.min(light * 0.7, 0.42);
                ctx.fillStyle = `rgba(255, 255, 255, ${alpha})`;
                ctx.fillRect(drawX, drawY, sliceWidth + 0.6, drawH);
            } else if (light < 0) {
                const alpha = Math.min(-light * 1.0, 0.52);
                ctx.fillStyle = `rgba(0, 0, 0, ${alpha})`;
                ctx.fillRect(drawX, drawY, sliceWidth + 0.6, drawH);
            }
        }

        // Flagpole rendering
        if (this.options.pole) {
            // Shadow behind pole
            ctx.fillStyle = 'rgba(0, 0, 0, 0.5)';
            ctx.fillRect(poleWidth + 2, 8, 3, h - 14);

            // Chrome/Metallic pole
            const poleGrad = ctx.createLinearGradient(0, 0, poleWidth, 0);
            poleGrad.addColorStop(0, '#64748B');
            poleGrad.addColorStop(0.3, '#F1F5F9');
            poleGrad.addColorStop(0.6, '#CBD5E1');
            poleGrad.addColorStop(1, '#334155');

            ctx.fillStyle = poleGrad;
            ctx.beginPath();
            ctx.roundRect ? ctx.roundRect(4, 10, poleWidth, h - 16, 2) : ctx.rect(4, 10, poleWidth, h - 16);
            ctx.fill();

            // Gold Finial Sphere at top of flagpole
            const ballX = 4 + poleWidth / 2;
            const ballY = 10;
            const ballGrad = ctx.createRadialGradient(ballX - 2, ballY - 2, 1, ballX, ballY, 7);
            ballGrad.addColorStop(0, '#FEF08A');
            ballGrad.addColorStop(0.5, '#EAB308');
            ballGrad.addColorStop(1, '#854D0E');
            ctx.fillStyle = ballGrad;
            ctx.beginPath();
            ctx.arc(ballX, ballY, 7, 0, Math.PI * 2);
            ctx.fill();

            // Brass grommet rings attaching flag to pole
            const ringGrad = ctx.createLinearGradient(poleWidth - 2, 0, poleWidth + 6, 0);
            ringGrad.addColorStop(0, '#CA8A04');
            ringGrad.addColorStop(0.5, '#FDE047');
            ringGrad.addColorStop(1, '#854D0E');

            // Top grommet
            ctx.fillStyle = ringGrad;
            ctx.beginPath();
            ctx.arc(flagX - 2, flagY + 8, 4, 0, Math.PI * 2);
            ctx.fill();

            // Bottom grommet
            ctx.beginPath();
            ctx.arc(flagX - 2, flagY + flagHeight - 8, 4, 0, Math.PI * 2);
            ctx.fill();
        }

        this.animId = requestAnimationFrame(this.render);
    }
}

/**
 * 13. Initialize Home Card Waving Flag
 */
let cardFlagInstance = null;

function initWavingFlag() {
    const cardCanvas = document.getElementById('cardFlagCanvas');
    if (!cardCanvas) return;

    const imgSrc = cardCanvas.getAttribute('data-flag-src') || '/images/bendera-himadikom.jpg';
    cardFlagInstance = new WavingFlag(cardCanvas, imgSrc, {
        pole: true,
        amplitude: 15,
        speed: 0.0036,
    });

    // Pause when offscreen to save battery/CPU
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                cardFlagInstance.start();
            } else {
                cardFlagInstance.stop();
            }
        });
    }, { threshold: 0.05 });
    observer.observe(cardCanvas);

    // Boost wind button
    const gustBtn = document.getElementById('flagWindGustBtn');
    if (gustBtn) {
        gustBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            cardFlagInstance.gust(2.6);
            showToast('💨 Hembusan angin kencang meniup bendera HIMADIKOM!', 'success');
        });
    }
}

/**
 * Refined Human Toast Notifications
 */
function showToast(message, type = 'success') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'fixed bottom-6 right-6 z-50 flex flex-col gap-3 max-w-sm w-full pointer-events-none';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const isSuccess = type === 'success';
    toast.className = `pointer-events-auto flex items-start gap-3 p-4 rounded-2xl border shadow-2xl backdrop-blur-xl transition-all duration-300 transform translate-y-4 opacity-0 ${
        isSuccess
            ? 'bg-[#0E1626]/95 border-emerald-500/30 text-emerald-100 shadow-emerald-950/40'
            : 'bg-[#180F16]/95 border-rose-500/30 text-rose-100 shadow-rose-950/40'
    }`;

    toast.innerHTML = `
        <div class="p-1 rounded-lg ${isSuccess ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400'}">
            ${
                isSuccess
                    ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
                    : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>'
            }
        </div>
        <div class="flex-1 text-sm font-medium leading-relaxed">${message}</div>
    `;

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-4', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
    });

    setTimeout(() => {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-4', 'opacity-0');
        setTimeout(() => toast.remove(), 350);
    }, 4000);
}
