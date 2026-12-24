const dialog = document.querySelector('#lightbox');

if (dialog instanceof HTMLDialogElement) {
    const image = dialog.querySelector('img');
    const title = dialog.querySelector('.lightbox-title');

    document.querySelectorAll('.open-photo').forEach((button) => {
        button.addEventListener('click', () => {
            if (!(image instanceof HTMLImageElement) || !(title instanceof HTMLElement)) {
                return;
            }
            image.src = button.getAttribute('data-full') ?? '';
            image.alt = button.getAttribute('data-title') ?? '';
            title.textContent = button.getAttribute('data-title') ?? '';
            dialog.showModal();
        });
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

const track = document.querySelector('[data-hero-track]');
const grid = document.querySelector('[data-hero-grid]');
const copy = document.querySelector('[data-hero-copy]');
const shade = document.querySelector('[data-hero-shade]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function heroScaleStart() {
    return window.matchMedia('(max-width: 799px)').matches ? 1.12 : 1.72;
}

function updateHeroScroll() {
    if (!(track instanceof HTMLElement) || !(grid instanceof HTMLElement)) {
        return;
    }
    if (reduceMotion.matches) {
        grid.style.transform = 'none';
        if (copy instanceof HTMLElement) {
            copy.style.opacity = '1';
        }
        if (shade instanceof HTMLElement) {
            shade.style.opacity = '1';
        }
    } else {
        const travel = Math.max(1, track.offsetHeight - window.innerHeight);
        const progress = Math.min(1, Math.max(0, -track.getBoundingClientRect().top / travel));
        const scale = heroScaleStart() - progress * (heroScaleStart() - 1);
        grid.style.transform = `scale(${scale.toFixed(4)})`;

        const fade = Math.min(1, progress / 0.42);
        if (copy instanceof HTMLElement) {
            copy.style.opacity = String(1 - fade);
            copy.style.pointerEvents = fade > 0.85 ? 'none' : 'auto';
        }
        if (shade instanceof HTMLElement) {
            shade.style.opacity = String(1 - Math.min(1, progress / 0.72));
        }
    }

    const header = document.querySelector('.site-header');
    if (header instanceof HTMLElement) {
        const pastHero = track.getBoundingClientRect().bottom <= window.innerHeight + 8;
        header.classList.toggle('is-solid', pastHero);
    }
}

if (track instanceof HTMLElement && grid instanceof HTMLElement) {
    updateHeroScroll();
    window.addEventListener('scroll', updateHeroScroll, { passive: true });
    window.addEventListener('resize', updateHeroScroll);
    reduceMotion.addEventListener('change', updateHeroScroll);
}
