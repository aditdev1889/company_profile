document.addEventListener('DOMContentLoaded', () => {
    // --- Header scroll effect ---
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // --- Mobile Menu Toggle ---
    const burger = document.querySelector('.burger');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');

    if (burger) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('toggle');
            navMenu.classList.toggle('active');
        });
    }

    // Close menu when a link is clicked
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu.classList.contains('active')) {
                burger.classList.remove('toggle');
                navMenu.classList.remove('active');
            }
        });
    });

    // --- Active Link on Scroll ---
    const sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', () => {
        let scrollY = window.pageYOffset;

        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 120; // offset for sticky header
            const sectionId = current.getAttribute('id');
            const navLink = document.querySelector(`.nav-menu a[href*=${sectionId}]`);

            if (navLink) {
                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    navLink.classList.add('active');
                } else {
                    navLink.classList.remove('active');
                }
            }
        });
    });

    // --- Product Filtering ---
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(button => button.classList.remove('active'));
            // Add active class to clicked button
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            productCards.forEach(card => {
                const category = card.getAttribute('data-category');
                
                if (filterValue === 'all' || category === filterValue) {
                    card.style.display = 'flex';
                    // Trigger fade-in effect
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(15px)';
                    // Delay hiding to let transitions finish
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // --- WhatsApp Contact Form Integration ---
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // Get form values
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!name || !phone || !message) {
                alert('Silakan isi kolom Nama, Nomor WhatsApp, dan Detail Pesan.');
                return;
            }

            // Target company WhatsApp number (PT. Prima Kreasi Framedia)
            // Example: 628123456789 (Use Indonesian country code)
            const targetWaNumber = '6281212345678'; 

            // Construct WhatsApp Message
            const locale = document.documentElement.lang || 'id';
            let waText = '';

            if (locale === 'en') {
                waText = `*New Inquiries from Company Profile Website*\n\n` +
                         `*Name:* ${name}\n` +
                         `*Email:* ${email || '-'}\n` +
                         `*WhatsApp:* ${phone}\n` +
                         `*Print Details:* ${message}`;
            } else {
                waText = `*Pertanyaan Baru dari Website Company Profile*\n\n` +
                         `*Nama:* ${name}\n` +
                         `*Email:* ${email || '-'}\n` +
                         `*WhatsApp:* ${phone}\n` +
                         `*Detail Kebutuhan:* ${message}`;
            }

            // Encode text for URL
            const encodedText = encodeURIComponent(waText);
            const waUrl = `https://wa.me/${targetWaNumber}?text=${encodedText}`;

            // Redirect to WhatsApp
            window.open(waUrl, '_blank');
        });
    }

    // --- Scroll Reveal Animation ---
    const reveals = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        reveals.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150; // offset for activation

            if (elementTop < windowHeight - elementVisible) {
                element.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);
    // Trigger once on load in case elements are already visible
    revealOnScroll();
});
