document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu Drawer Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    // Hero "Tonton Profil Ulam" smooth scroll
    const watchBtn = document.getElementById('hero-watch-compro');
    if (watchBtn) {
        watchBtn.addEventListener('click', () => {
            const section = document.getElementById('compro-video-section');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Company Profile Video Preview Player (when no local video file is present)
    const comproPlayer = document.getElementById('compro-preview-player');
    if (comproPlayer) {
        const chapters = JSON.parse(comproPlayer.dataset.chapters || '[]');
        const playLabel = comproPlayer.dataset.playLabel || 'Putar Pratinjau';
        const pauseLabel = comproPlayer.dataset.pauseLabel || 'Jeda Pratinjau';
        const toggleBtn = document.getElementById('compro-play-toggle');
        const labelEl = document.getElementById('compro-play-label');
        const iconEl = document.getElementById('compro-play-icon');
        const dotEl = document.getElementById('compro-status-dot');
        const posterEl = document.getElementById('compro-poster');
        const progressEl = document.getElementById('compro-progress-bar');

        let playing = false;
        let chapterIdx = 0;
        let progress = 18;
        let timer = null;

        const playSvg = '<svg class="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
        const pauseSvg = '<svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>';

        const syncUi = () => {
            if (labelEl) labelEl.textContent = playing ? pauseLabel : playLabel;
            if (iconEl) iconEl.innerHTML = playing ? pauseSvg : playSvg;
            if (dotEl) {
                dotEl.classList.toggle('bg-aqua', playing);
                dotEl.classList.toggle('animate-pulse', playing);
                dotEl.classList.toggle('bg-aqua-soft', !playing);
            }
            if (progressEl) progressEl.style.width = `${progress}%`;
            if (posterEl && chapters[chapterIdx]?.img) {
                posterEl.src = chapters[chapterIdx].img;
            }
        };

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                playing = !playing;
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
                if (playing) {
                    timer = setInterval(() => {
                        progress = (progress + 2) % 100;
                        if (progress === 0 && chapters.length > 0) {
                            chapterIdx = (chapterIdx + 1) % chapters.length;
                        }
                        syncUi();
                    }, 250);
                }
                syncUi();
            });
        }
    }

    // Home Product Category Filter Pills
    const homeFilterBtns = document.querySelectorAll('[data-home-filter]');
    const homeProductCards = document.querySelectorAll('[data-home-product-card]');
    if (homeFilterBtns.length && homeProductCards.length) {
        homeFilterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.homeFilter;

                homeFilterBtns.forEach((b) => {
                    const active = b.dataset.homeFilter === selected;
                    b.classList.toggle('bg-teal-primary', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-teal-primary', active);
                    b.classList.toggle('hover:bg-teal-dark', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-teal-dark', !active);
                    b.classList.toggle('border-aqua', !active);
                    b.classList.toggle('hover:bg-aqua-tint', !active);
                });

                homeProductCards.forEach((card) => {
                    const match = selected === 'all' || card.dataset.category === selected;
                    card.classList.toggle('hidden', !match);
                });
            });
        });
    }

    // Channel Tabs (if rendered)
    const channelBtns = document.querySelectorAll('[data-channel-tab]');
    const channelPanels = document.querySelectorAll('[data-channel-panel]');
    if (channelBtns.length && channelPanels.length) {
        channelBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.channelTab;

                channelBtns.forEach((b) => {
                    const active = b.dataset.channelTab === selected;
                    b.classList.toggle('bg-teal-primary', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-teal-primary', active);
                    b.classList.toggle('hover:bg-teal-dark', active);
                    b.classList.toggle('shadow-sm', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-teal-dark', !active);
                    b.classList.toggle('border-aqua', !active);
                    b.classList.toggle('hover:bg-aqua-tint', !active);
                });

                channelPanels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.channelPanel !== selected);
                });
            });
        });
    }

    // Partner Role Radio Card Selection Visual State
    const partnerRadios = document.querySelectorAll('.partner-type-radio');
    if (partnerRadios.length) {
        const updatePartnerCards = () => {
            partnerRadios.forEach((radio) => {
                const card = radio.closest('label');
                if (!card) return;
                const active = radio.checked;
                card.classList.toggle('border-teal-primary', active);
                card.classList.toggle('bg-aqua-tint', active);
                card.classList.toggle('ring-1', active);
                card.classList.toggle('ring-teal-primary', active);
                card.classList.toggle('border-aqua/80', !active);
                card.classList.toggle('bg-white', !active);
            });
        };

        partnerRadios.forEach((radio) => {
            radio.addEventListener('change', updatePartnerCards);
        });
    }

    // Auto-dismiss flash toast notification
    const toast = document.getElementById('flash-toast');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            setTimeout(() => toast.remove(), 350);
        }, 4200);
    }
});
