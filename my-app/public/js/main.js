// ============================================
// Form Validation
// ============================================

(function() {
    'use strict';

    const form = document.getElementById('bookingForm');
    const inputs = {
        name: document.getElementById('name'),
        phone: document.getElementById('phone'),
        pickup: document.getElementById('pickup'),
        destination: document.getElementById('destination'),
        datetime: document.getElementById('datetime'),
        message: document.getElementById('message')
    };

    const errorElements = {
        name: document.getElementById('nameError'),
        phone: document.getElementById('phoneError'),
        pickup: document.getElementById('pickupError'),
        destination: document.getElementById('destinationError'),
        datetime: document.getElementById('datetimeError')
    };

    const successMessage = document.getElementById('formSuccess');

    // Validation rules
    const validators = {
        name: {
            validate: (value) => {
                if (!value.trim()) {
                    return 'Le nom est requis';
                }
                if (value.trim().length < 2) {
                    return 'Le nom doit contenir au moins 2 caractères';
                }
                if (!/^[a-zA-ZÀ-ÿ\s'-]+$/.test(value.trim())) {
                    return 'Le nom ne peut contenir que des lettres, espaces, tirets et apostrophes';
                }
                return '';
            }
        },
        phone: {
            validate: (value) => {
                if (!value.trim()) {
                    return 'Le numéro de téléphone est requis';
                }
                // Accepts French phone numbers: +33, 0, or international format
                const phoneRegex = /^(\+33|0)[1-9](\d{2}){4}$/;
                const cleaned = value.replace(/\s/g, '');
                if (!phoneRegex.test(cleaned)) {
                    return 'Veuillez entrer un numéro de téléphone valide (ex: +33 7 58 04 05 94 ou 07 58 04 05 94)';
                }
                return '';
            }
        },
        pickup: {
            validate: (value) => {
                if (!value.trim()) {
                    return 'L\'adresse de départ est requise';
                }
                if (value.trim().length < 5) {
                    return 'Veuillez entrer une adresse complète';
                }
                return '';
            }
        },
        destination: {
            validate: (value) => {
                if (!value.trim()) {
                    return 'L\'adresse de destination est requise';
                }
                if (value.trim().length < 5) {
                    return 'Veuillez entrer une adresse complète';
                }
                return '';
            }
        },
        datetime: {
            validate: (value) => {
                if (!value) {
                    return 'La date et l\'heure sont requises';
                }
                const selectedDate = new Date(value);
                const now = new Date();
                if (selectedDate < now) {
                    return 'La date et l\'heure doivent être dans le futur';
                }
                return '';
            }
        }
    };

    // Set minimum datetime to now
    function setMinDateTime() {
        if (!inputs.datetime) return;
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        inputs.datetime.min = `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    // Validate individual field
    function validateField(fieldName) {
        const input = inputs[fieldName];
        const errorElement = errorElements[fieldName];
        const validator = validators[fieldName];

        if (!validator) return true;

        const error = validator.validate(input.value);
        
        if (error) {
            input.classList.add('booking-form__input--error');
            errorElement.textContent = error;
            return false;
        } else {
            input.classList.remove('booking-form__input--error');
            errorElement.textContent = '';
            return true;
        }
    }

    // Validate all fields
    function validateForm() {
        let isValid = true;
        
        Object.keys(validators).forEach(fieldName => {
            if (!validateField(fieldName)) {
                isValid = false;
            }
        });

        return isValid;
    }

    // Show success message
    function showSuccess() {
        successMessage.style.display = 'block';
        form.reset();
        setMinDateTime();
        
        // Scroll to success message
        successMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
        // Hide success message after 5 seconds
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 5000);
    }

    // Handle form submission
    function handleSubmit(e) {
        e.preventDefault();
        
        // Hide previous success message
        successMessage.style.display = 'none';

        if (validateForm()) {
            // Save reservation to localStorage
            const reservation = {
                name: inputs.name.value,
                phone: inputs.phone.value,
                pickup: inputs.pickup.value,
                destination: inputs.destination.value,
                datetime: inputs.datetime.value,
                message: inputs.message.value
            };
            let reservations = JSON.parse(localStorage.getItem('reservations') || '[]');
            reservations.push(reservation);
            localStorage.setItem('reservations', JSON.stringify(reservations));
            showSuccess();
        } else {
            // Focus on first error field
            const firstErrorField = Object.keys(validators).find(fieldName => {
                return !validateField(fieldName);
            });
            if (firstErrorField) {
                inputs[firstErrorField].focus();
                inputs[firstErrorField].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }

    // Add event listeners
    function init() {
        // Set minimum datetime
        setMinDateTime();

        // Form submission
        if (form) {
            form.addEventListener('submit', handleSubmit);

            // Real-time validation on blur
            Object.keys(validators).forEach(fieldName => {
                if (inputs[fieldName]) {
                    inputs[fieldName].addEventListener('blur', () => {
                        validateField(fieldName);
                    });

                    // Clear error on input
                    inputs[fieldName].addEventListener('input', () => {
                        if (inputs[fieldName].classList.contains('booking-form__input--error')) {
                            validateField(fieldName);
                        }
                    });
                }
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Button 1: Réserver maintenant - Call phone
        const btnReserveNow = document.getElementById('btnReserveNow');
        if (btnReserveNow) {
            btnReserveNow.addEventListener('click', function() {
                window.location.href = 'tel:+33758040594';
            });
        }

        // Button 2: Remplir la fiche de réservation - Scroll to form
        const btnFillForm = document.getElementById('btnFillForm');
        if (btnFillForm) {
            btnFillForm.addEventListener('click', function(e) {
                e.preventDefault();
                const bookingSection = document.getElementById('reservation');
                if (bookingSection) {
                    bookingSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        }

        // Button 3: Estimer ma course - Redirect to estimation page
        const btnEstimate = document.getElementById('btnEstimate');
        if (btnEstimate) {
            btnEstimate.addEventListener('click', function() {
                window.location.href = 'estimation.html';
            });
        }

        // Mobile menu toggle (if needed in future)
        const menuToggle = document.querySelector('.header__menu-toggle');
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                const nav = document.querySelector('.header__nav');
                if (nav) {
                    nav.classList.toggle('header__nav--open');
                }
            });
        }

        // Burger menu toggle
        const burgerMenu = document.getElementById('burgerMenu');
        const navMenu = document.getElementById('navMenu');
        if (burgerMenu && navMenu) {
            burgerMenu.addEventListener('click', function() {
                navMenu.classList.toggle('active');
            });
            
            // Close menu when clicking on a link
            navMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    navMenu.classList.remove('active');
                });
            });
        }

        // Fill form from URL parameters (Estimation Redirect)
        const urlParams = new URLSearchParams(window.location.search);
        let prefilled = false;
        if (urlParams.has('pickup') && inputs.pickup) {
            inputs.pickup.value = urlParams.get('pickup');
            prefilled = true;
        }
        if (urlParams.has('destination') && inputs.destination) {
            inputs.destination.value = urlParams.get('destination');
            prefilled = true;
        }
        if (prefilled) {
            // Give layout a moment to settle, then scroll to reservation block
            setTimeout(() => {
                const rsec = document.getElementById('reservation');
                if (rsec) rsec.scrollIntoView({behavior: 'smooth', block: 'start'});
            }, 600);
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

// ============================================
// Scroll Animations
// ============================================

(function() {
    'use strict';

    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                // Stop observing once animated
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Initialize scroll animations
    function initScrollAnimations() {
        // Add animation classes to elements
        const animateElements = document.querySelectorAll(`
            .intro__title,
            .intro__text,
            .intro__subtitle,
            .intro__description,
            .services__title,
            .service-card,
            .mission__title,
            .mission__text-content,
            .mission__visual,
            .steps__title,
            .step,
            .booking__title,
            .booking__intro,
            .booking__form-title,
            .faq__title,
            .faq__item
        `);

        animateElements.forEach((el, index) => {
            // Determine animation type based on element
            if (el.classList.contains('service-card')) {
                el.classList.add('animate-slide-up');
                el.style.transitionDelay = `${index * 0.1}s`;
            } else if (el.classList.contains('step')) {
                el.classList.add('animate-slide-left');
                el.style.transitionDelay = `${index * 0.15}s`;
            } else if (el.classList.contains('faq__item')) {
                el.classList.add('animate-scale');
                el.style.transitionDelay = `${index * 0.1}s`;
            } else if (el.classList.contains('mission__visual')) {
                el.classList.add('animate-slide-right');
            } else if (el.classList.contains('mission__title') || el.classList.contains('mission__text-content')) {
                el.classList.add('animate-slide-left');
            } else {
                el.classList.add('animate-slide-up');
            }
            
            observer.observe(el);
        });
    }

    // Parallax effect for hero section
    function initParallax() {
        const heroCar = document.querySelector('.hero__car');
        const heroCards = document.querySelectorAll('.hero__card');
        const missionCar = document.querySelector('.mission__car-image');

        if (window.innerWidth > 768) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * 0.5;

                if (heroCar) {
                    heroCar.style.transform = `translateY(${rate * 0.3}px)`;
                }

                heroCards.forEach((card, index) => {
                    const delay = index * 0.2;
                    card.style.transform = `translateY(${rate * (0.2 + delay)}px)`;
                });

                if (missionCar) {
                    missionCar.style.transform = `translateY(${rate * 0.2}px) rotate(-5deg)`;
                }
            });
        }
    }

    // Smooth reveal for header on scroll
    function initHeaderScroll() {
        const header = document.querySelector('.header');
        let lastScroll = 0;

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                header.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.15)';
                header.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            } else {
                header.style.boxShadow = '0 2px 4px rgba(0, 0, 0, 0.1)';
                header.style.backgroundColor = '#FFFFFF';
            }

            // Hide/show header on scroll
            if (currentScroll > lastScroll && currentScroll > 200) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }

            lastScroll = currentScroll;
        });
    }

    // Animate numbers/counters
    function animateCounter(element, target, duration = 2000) {
        let current = 0;
        const increment = target / (duration / 16);
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 16);
    }

    // Enhanced button hover effects
    function initButtonAnimations() {
        const buttons = document.querySelectorAll('.btn');
        
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) scale(1.02)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });

            button.addEventListener('mousedown', function() {
                this.style.transform = 'translateY(0) scale(0.98)';
            });

            button.addEventListener('mouseup', function() {
                this.style.transform = 'translateY(-2px) scale(1.02)';
            });
        });
    }

    // Stagger animation for service cards
    function initStaggerAnimations() {
        const serviceCards = document.querySelectorAll('.service-card');
        
        serviceCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }

    // Smooth scroll with offset for fixed header
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        const headerOffset = 80;
                        const elementPosition = target.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    }

    // Car animation on hero
    function initCarAnimation() {
        const car = document.querySelector('.hero__car-svg');
        if (car) {
            // Subtle continuous animation
            setInterval(() => {
                car.style.transform = 'translateY(-2px)';
                setTimeout(() => {
                    car.style.transform = 'translateY(2px)';
                }, 1000);
            }, 2000);
        }
    }

    // Initialize all animations
    function init() {
        initScrollAnimations();
        initParallax();
        initHeaderScroll();
        initButtonAnimations();
        initSmoothScroll();
        initCarAnimation();
        
        // Delay stagger animations slightly
        setTimeout(() => {
            initStaggerAnimations();
        }, 300);
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Re-initialize on resize (for mobile/desktop switch)
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            initParallax();
        }, 250);
    });
})();

// ============================================
// Theme Management (Light/Dark Mode)
// ============================================
(function() {
    'use strict';
    
    function initTheme() {
        const toggleBtn = document.getElementById('themeToggle');
        const icon = toggleBtn ? toggleBtn.querySelector('i') : null;
        
        // 1. Check system preference or localStorage
        let currentTheme = localStorage.getItem('theme');
        if (!currentTheme) {
            // Support OS preferences if no explicit choice was made
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            currentTheme = prefersDark ? 'dark' : 'light';
        }
        
        // 2. Apply theme
        if (currentTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            if (icon) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }
        
        // 3. Handle click
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                
                if (isDark) {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                    if (icon) {
                        icon.classList.remove('fa-sun');
                        icon.classList.add('fa-moon');
                    }
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    if (icon) {
                        icon.classList.remove('fa-moon');
                        icon.classList.add('fa-sun');
                    }
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTheme);
    } else {
        initTheme();
    }
})();
