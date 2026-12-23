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
                    const cats = (card.dataset.categories || card.dataset.category || '').split(',');
                    const match = selected === 'all'
                        ? card.dataset.homeFeatured !== '0'
                        : cats.includes(selected);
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

    // Catalog Filter Bar: Multi-Select Category Dropdown + Sort Auto-Submit
    const catalogForm = document.getElementById('catalog-filter-form');
    const catalogDropdown = document.getElementById('catalog-category-dropdown');
    const catalogToggle = document.getElementById('catalog-category-toggle');
    const catalogMenu = document.getElementById('catalog-category-menu');
    const catalogLabel = document.getElementById('catalog-category-label');
    const catalogCheckboxes = document.querySelectorAll('.catalog-category-checkbox');
    const catalogReset = document.getElementById('catalog-category-reset');
    const catalogSort = document.getElementById('catalog-sort-select');

    if (catalogForm && catalogSort) {
        catalogSort.addEventListener('change', () => {
            catalogForm.submit();
        });
    }

    if (catalogForm && catalogDropdown && catalogToggle && catalogMenu) {
        const getCheckedSignature = () => Array.from(catalogCheckboxes)
            .filter((cb) => cb.checked)
            .map((cb) => cb.value)
            .join(',');

        const syncCategoryLabel = () => {
            if (!catalogLabel) return;
            const checked = Array.from(catalogCheckboxes).filter((cb) => cb.checked);
            if (checked.length === 0) {
                catalogLabel.textContent = catalogToggle.dataset.placeholder || 'Semua Kategori';
            } else if (checked.length === 1) {
                catalogLabel.textContent = checked[0].dataset.label || checked[0].value;
            } else {
                const tpl = catalogToggle.dataset.countTemplate || '__COUNT__ selected';
                catalogLabel.textContent = tpl.replace('__COUNT__', String(checked.length));
            }
        };

        let openSignature = getCheckedSignature();

        catalogToggle.addEventListener('click', () => {
            const isHidden = catalogMenu.classList.toggle('hidden');
            catalogToggle.setAttribute('aria-expanded', String(!isHidden));
            if (!isHidden) {
                openSignature = getCheckedSignature();
            }
        });

        catalogCheckboxes.forEach((cb) => {
            cb.addEventListener('change', syncCategoryLabel);
        });

        if (catalogReset) {
            catalogReset.addEventListener('click', () => {
                catalogCheckboxes.forEach((cb) => {
                    cb.checked = false;
                });
                syncCategoryLabel();
                catalogForm.submit();
            });
        }

        document.addEventListener('click', (event) => {
            if (!catalogMenu.classList.contains('hidden') && !catalogDropdown.contains(event.target)) {
                catalogMenu.classList.add('hidden');
                catalogToggle.setAttribute('aria-expanded', 'false');
                if (getCheckedSignature() !== openSignature) {
                    catalogForm.submit();
                }
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !catalogMenu.classList.contains('hidden')) {
                catalogMenu.classList.add('hidden');
                catalogToggle.setAttribute('aria-expanded', 'false');
            }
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
