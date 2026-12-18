(() => {
    const reducedMotion = Boolean(
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );

    // 1. Hero Showcase Switcher
    const heroCard = document.getElementById('heroShowcaseCard');
    if (heroCard) {
        let heroItems = [];
        try {
            heroItems = JSON.parse(heroCard.dataset.heroItems || '[]');
        } catch {
            heroItems = [];
        }

        const heroImg = document.getElementById('heroShowcaseImage');
        const heroTitle = document.getElementById('heroShowcaseTitle');
        const heroSubtitle = document.getElementById('heroShowcaseSubtitle');
        const heroNoteTitle = document.getElementById('heroNoteTitle');
        const heroCounter = document.getElementById('heroCounter');
        const heroPrev = document.getElementById('heroPrevBtn');
        const heroNext = document.getElementById('heroNextBtn');

        if (heroItems.length > 1 && heroTitle && heroSubtitle) {
            let heroIndex = 0;
            let heroTimer = null;

            const renderHero = (index) => {
                heroIndex = (index + heroItems.length) % heroItems.length;
                const item = heroItems[heroIndex];

                heroCard.classList.add('is-switching');
                window.setTimeout(() => {
                    if (heroImg && item.image) {
                        heroImg.src = item.image;
                        heroImg.alt = `Foto barang ${item.title}`;
                    }
                    heroTitle.textContent = item.title;
                    heroSubtitle.textContent = item.subtitle.length > 70
                        ? `${item.subtitle.slice(0, 67)}...`
                        : item.subtitle;
                    if (heroNoteTitle) {
                        heroNoteTitle.textContent = item.title;
                    }
                    if (heroCounter) {
                        heroCounter.textContent = `${heroIndex + 1}/${heroItems.length}`;
                    }
                    heroCard.classList.remove('is-switching');
                }, reducedMotion ? 0 : 120);
            };

            const startHeroAuto = () => {
                if (reducedMotion || heroTimer) {
                    return;
                }
                heroTimer = window.setInterval(() => renderHero(heroIndex + 1), 4500);
            };

            const stopHeroAuto = () => {
                if (heroTimer) {
                    window.clearInterval(heroTimer);
                    heroTimer = null;
                }
            };

            heroPrev?.addEventListener('click', () => {
                stopHeroAuto();
                renderHero(heroIndex - 1);
            });

            heroNext?.addEventListener('click', () => {
                stopHeroAuto();
                renderHero(heroIndex + 1);
            });

            heroCard.addEventListener('mouseenter', stopHeroAuto);
            heroCard.addEventListener('mouseleave', startHeroAuto);
            startHeroAuto();
        }
    }

    // 2. Lando Norris-style Fanned Card Deck
    const deck = document.getElementById('fanDeck');
    if (!deck) {
        return;
    }

    const cards = Array.from(deck.querySelectorAll('.fan-card'));
    const dots = Array.from(deck.querySelectorAll('[data-fan-dot]'));
    const prevBtn = document.getElementById('fanPrev');
    const nextBtn = document.getElementById('fanNext');
    const counter = document.getElementById('fanCounter');
    const total = cards.length;

    if (total === 0) {
        return;
    }

    let activeIndex = 0;

    const getOffset = (index) => {
        if (total === 1) {
            return 0;
        }
        if (total === 2) {
            if (index === activeIndex) {
                return 0;
            }
            return activeIndex === 0 ? 1 : -1;
        }

        let diff = index - activeIndex;
        if (diff > total / 2) {
            diff -= total;
        }
        if (diff < -total / 2) {
            diff += total;
        }
        return diff;
    };

    const updateDeck = (newIndex) => {
        activeIndex = ((newIndex % total) + total) % total;

        cards.forEach((card, index) => {
            const offset = getOffset(index);
            const absOffset = Math.abs(offset);

            if (absOffset > 2) {
                card.dataset.pos = 'hidden';
                card.setAttribute('aria-hidden', 'true');
            } else {
                card.dataset.pos = String(offset);
                card.setAttribute('aria-hidden', offset === 0 ? 'false' : 'true');
            }
        });

        dots.forEach((dot, index) => {
            const isActive = index === activeIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        if (counter) {
            const currentText = String(activeIndex + 1).padStart(2, '0');
            const totalText = String(total).padStart(2, '0');
            counter.textContent = `${currentText} / ${totalText}`;
        }
    };

    cards.forEach((card, index) => {
        card.addEventListener('click', (event) => {
            if (card.dataset.pos !== '0') {
                event.preventDefault();
                updateDeck(index);
            }
        });
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => updateDeck(index));
    });

    prevBtn?.addEventListener('click', () => updateDeck(activeIndex - 1));
    nextBtn?.addEventListener('click', () => updateDeck(activeIndex + 1));

    deck.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            updateDeck(activeIndex - 1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            updateDeck(activeIndex + 1);
        }
    });

    // Pointer swipe / drag support
    let pointerStartX = null;
    const stage = deck.querySelector('.fan-stage');

    stage?.addEventListener('pointerdown', (event) => {
        if (event.target.closest('a, button')) {
            return;
        }
        pointerStartX = event.clientX;
    });

    stage?.addEventListener('pointerup', (event) => {
        if (pointerStartX === null) {
            return;
        }
        const deltaX = event.clientX - pointerStartX;
        pointerStartX = null;

        if (Math.abs(deltaX) > 40) {
            updateDeck(deltaX < 0 ? activeIndex + 1 : activeIndex - 1);
        }
    });

    stage?.addEventListener('pointercancel', () => {
        pointerStartX = null;
    });

    updateDeck(0);
})();

