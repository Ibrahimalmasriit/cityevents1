document.addEventListener('DOMContentLoaded', function() {
    initPageDirection();
    initDarkMode();
    initScrollToTop();
    initNavbarScroll();
    initHeroSlider();
    initGallery();
    fixRTLStyles();
    updatePageDirectionOnLangChange();
    fixSearchInputs();   
});

//   اتجاه الصفحة حسب اللغة 
function initPageDirection() {
    const html = document.documentElement;
    const currentLang = html.getAttribute('lang');
    
    if (!html.getAttribute('dir')) {
        if (currentLang === 'ar') {
            html.setAttribute('dir', 'rtl');
        } else {
            html.setAttribute('dir', 'ltr');
        }
    }
}
function fixRTLStyles() {
    const html = document.documentElement;
    const isRTL = html.getAttribute('dir') === 'rtl';
    
    if (isRTL) {
        document.body.classList.add('rtl');
        document.body.classList.remove('ltr');
    } else {
        document.body.classList.add('ltr');
        document.body.classList.remove('rtl');
    }
}

// حقل البحث حسب اللغة
function fixSearchInputs() {
    const html = document.documentElement;
    const isRTL = html.getAttribute('dir') === 'rtl';
    
    const searchInputs = document.querySelectorAll('#searchInput, .form-control');
    searchInputs.forEach(input => {
        if (isRTL) {
            input.style.textAlign = 'right';
            input.style.direction = 'rtl';
        } else {
            input.style.textAlign = 'left';
            input.style.direction = 'ltr';
        }
    });

    const searchForm = document.querySelector('#filterForm');
    if (searchForm && isRTL) {
        const inputGroup = searchForm.querySelector('.input-group');
        if (inputGroup) {
            inputGroup.style.direction = 'rtl';
            inputGroup.style.flexDirection = 'row';
        }
    }
}
function updatePageDirectionOnLangChange() {
    const langLinks = document.querySelectorAll('a[href*="lang="]');
    langLinks.forEach(link => {
        link.addEventListener('click', function() {
            setTimeout(() => {
                initPageDirection();
                fixRTLStyles();
                fixSearchInputs();
            }, 100);
        });
    });
}

//    وضع الدارك مود 
function initDarkMode() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (!darkModeToggle) return;

    const prefersDarkScheme = window.matchMedia("(prefers-color-scheme: dark)");
    let currentTheme = localStorage.getItem('theme');

    if (currentTheme === null) {
        currentTheme = prefersDarkScheme.matches ? 'dark' : 'light';
        localStorage.setItem('theme', currentTheme);
    }

    if (currentTheme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
        darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    } else {
        document.body.removeAttribute('data-theme');
        darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }

    darkModeToggle.addEventListener('click', function() {
        const theme = document.body.getAttribute('data-theme');
        if (theme === 'dark') {
            document.body.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
            this.innerHTML = '<i class="fas fa-moon"></i>';
        } else {
            document.body.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            this.innerHTML = '<i class="fas fa-sun"></i>';
        }
    });
}

// زر السكرول للاعلى
function initScrollToTop() {
    const scrollToTopBtn = document.getElementById('scrollToTop');
    if (!scrollToTopBtn) return;

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.style.display = 'flex';
        } else {
            scrollToTopBtn.style.display = 'none';
        }
    });

    scrollToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}
function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

//  سلايدر الصور  
function initHeroSlider() {
    const slides = document.querySelectorAll('.slide');
    if (slides.length === 0) return;
    
    let currentSlide = 0;
    
    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    setInterval(nextSlide, 3000);
}

//  معرض الصور 
function initGallery() {
    const galleryModal = document.getElementById('galleryModal');
    if (!galleryModal) return;
    
    const carousel = new bootstrap.Carousel(document.getElementById('galleryCarousel'));
    const currentSlideEl = document.getElementById('currentSlide');
    const totalSlidesEl = document.getElementById('totalSlides');
    
    if (totalSlidesEl) {
        totalSlidesEl.textContent = document.querySelectorAll('.carousel-item').length;
    }
    
    document.getElementById('galleryCarousel').addEventListener('slid.bs.carousel', function (e) {
        if (currentSlideEl) {
            currentSlideEl.textContent = e.to + 1;
        }
    });
    
    const galleryThumbs = document.querySelectorAll('[data-bs-slide-to]');
    galleryThumbs.forEach((thumb, index) => {
        thumb.addEventListener('click', function() {
            carousel.to(index);
        });
    });
}

//  توابع لأزار التقويم والمشاركة 
function addToCalendar(eventTitle, eventDate, eventLocation, eventDescription) {
    alert(`تمت إضافة الفعالية "${eventTitle}" إلى التقويم الخاص بك في ${eventDate} في ${eventLocation}.`);
}

function shareEvent(eventTitle, eventUrl) {
    if (navigator.share) {
        navigator.share({
            title: eventTitle,
            url: eventUrl,
        }).then(() => {
            console.log('شكراً للمشاركة!');
        }).catch(console.error);
    } else {
        prompt("يمكنك مشاركة هذه الفعالية عبر الرابط التالي:", eventUrl);
    }
}

//   تلقائي عند تغيير حجم النافذة 
window.addEventListener('resize', function() {
    fixSearchInputs();
});

//   عند تحميل الصفحة بالكامل 
window.addEventListener('load', function() {
    fixSearchInputs();
});