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
