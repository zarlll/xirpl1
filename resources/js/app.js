import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


/* =================================
   HERO PARALLAX
================================= */

document.addEventListener('DOMContentLoaded', () => {
    const hero = document.querySelector('.hero');

    if (!hero) return;

    let ticking = false;

    function updateParallax() {
        const scrollPosition = window.scrollY;

        if (scrollPosition < hero.offsetHeight) {
            hero.style.backgroundPosition =
                `center calc(50% + ${scrollPosition * 0.25}px)`;
        }

        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }, { passive: true });
});


/* ABOUT SECTION REVEAL */

const aboutSection = document.querySelector('.about-section');

if (aboutSection) {
    const aboutObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                aboutSection.classList.add('show-animation');
            } else {
                aboutSection.classList.remove('show-animation');
            }
        });
    }, {
        threshold: 0.2
    });

    aboutObserver.observe(aboutSection);
}


/* =================================
   GLOBAL SCROLL REVEAL
================================= */

const revealElements = document.querySelectorAll('[data-reveal]');

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
        } else {
            entry.target.classList.remove('is-visible');
        }
    });
}, {
    threshold: 0.15
});

revealElements.forEach(element => {
    revealObserver.observe(element);
});

/* ABOUT HEADING REPEAT ANIMATION */

const aboutHeading = document.querySelector(
    '.about-section .section-heading'
);

if (aboutHeading) {
    const headingObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                aboutHeading.classList.add('is-visible');
            } else {
                aboutHeading.classList.remove('is-visible');
            }
        });
    }, {
        threshold: 0.2
    });

    headingObserver.observe(aboutHeading);
}


/* =================================
   HERO REPEATING TYPING EFFECT
================================= */

const typingElement = document.querySelector('#hero-typing');

if (typingElement) {
    const originalText = typingElement.textContent.trim();

    let index = 0;
    let isDeleting = false;

    function typeText() {
        if (!isDeleting) {
            typingElement.textContent = originalText.substring(0, index + 1);
            index++;

            if (index === originalText.length) {
                isDeleting = true;
                setTimeout(typeText, 2500);
                return;
            }
        } else {
            typingElement.textContent = originalText.substring(0, index - 1);
            index--;

            if (index === 0) {
    isDeleting = false;
    setTimeout(typeText, 1700);
    return;
}
        }

        const speed = isDeleting ? 100 : 90;

        setTimeout(typeText, speed);
    }

    typingElement.textContent = '';

    setTimeout(typeText, 900);
}


/* =================================
   ALBUM PHOTO MODAL
================================= */

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('#albumModal');
    const modalTitle = document.querySelector('#albumModalTitle');
    const modalGrid = document.querySelector('#albumModalGrid');
    const closeButton = document.querySelector('#closeAlbumModal');

    if (!modal || !modalTitle || !modalGrid || !closeButton) return;

    const albumCards = document.querySelectorAll('.album-card[data-album-photos]');

    function openAlbum(card) {
        const title = card.dataset.albumTitle;
        const photos = JSON.parse(card.dataset.albumPhotos || '[]');

        modalTitle.textContent = title;
        modalGrid.innerHTML = '';

        if (photos.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'album-modal-empty';
            empty.textContent = 'Belum ada foto di album ini.';
            modalGrid.appendChild(empty);
        }

        photos.forEach(photo => {
            const item = document.createElement('div');
            item.className = 'album-modal-item';

            const img = document.createElement('img');
            img.src = photo.url;
            img.alt = photo.caption || title;
            img.loading = 'lazy';

            item.appendChild(img);

            if (photo.caption) {
                const caption = document.createElement('p');
                caption.textContent = photo.caption;
                item.appendChild(caption);
            }

            modalGrid.appendChild(item);
        });

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeAlbum() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    albumCards.forEach(card => {
        card.addEventListener('click', () => openAlbum(card));

        card.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openAlbum(card);
            }
        });
    });

    closeButton.addEventListener('click', closeAlbum);

    modal.addEventListener('click', event => {
        if (event.target === modal) {
            closeAlbum();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeAlbum();
        }
    });
});
