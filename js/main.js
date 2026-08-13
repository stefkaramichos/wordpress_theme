// Ομαλή κύλιση συμπεριφοράς
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Parallax effect για sections με animations
window.addEventListener('scroll', function() {
    const parallaxElements = document.querySelectorAll('.hero, .bio-preview');
    parallaxElements.forEach(el => {
        if (el) {
            const scrollPosition = window.scrollY;
            const elementOffset = el.offsetTop;
            const distance = scrollPosition - elementOffset;
            
            if (el.style.backgroundAttachment !== 'fixed') {
                el.style.backgroundPosition = `0 ${distance * 0.5}px`;
            }
        }
    });
});

// Κινητοποίηση στοιχείων κατά την κύλιση
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Παρατηρήστε όλες τις κάρτες και στοιχεία υπηρεσιών
document.querySelectorAll('.card, .service-item, .gallery-item, .bio-preview-image').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// Εναλλαγή μενού για κινητά (αν προσθέσετε αργότερα ένα χάμπουργκερ μενού)
function toggleMobileMenu() {
    const nav = document.querySelector('nav');
    if (nav) {
        nav.classList.toggle('active');
    }
}

// Φόντο της γραμμής έργου κατά την κύλιση - ενισχυμένο
window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    if (header) {
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 8px 30px rgba(0, 0, 0, 0.12)';
            header.style.backgroundColor = 'rgba(255, 249, 245, 0.98)';
        } else {
            header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
            header.style.backgroundColor = '';
        }
    }
});

// Επικύρωση φόρμας (αν υπάρχει φόρμα επικοινωνίας)
const contactForm = document.querySelector('form[action*="admin-ajax"]');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Το μήνυμα στάλθηκε με επιτυχία!');
                this.reset();
            } else {
                alert('Υπήρξε σφάλμα κατά την αποστολή του μηνύματος. Προσπαθήστε ξανά.');
            }
        })
        .catch(error => {
            console.error('Σφάλμα:', error);
            alert('Σφάλμα κατά την αποστολή του μηνύματος');
        });
    });
}

// Προσθέστε κινητοποίηση σε στοιχεία της γαλερίας
document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.querySelector('img').style.transform = 'scale(1.1)';
    });
    
    item.addEventListener('mouseleave', function() {
        this.querySelector('img').style.transform = 'scale(1)';
    });
});

// Κινητοποίηση μετρητή για στατιστικά (αν προστεθεί)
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

// Καθυστερημένη φόρτωση εικόνων
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.add('loaded');
                imageObserver.unobserve(img);
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => imageObserver.observe(img));
}

// Κουμπί "Επιστροφή στην Κορυφή"
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Προσθέστε κινητοποίηση κύλισης στις επικεφαλίδες
document.querySelectorAll('h1, h2, h3').forEach((heading, index) => {
    heading.style.animation = `fadeIn 0.8s ease ${index * 0.1}s both`;
});

console.log('Σενάρια θέματος ψυχολόγου φορτώθηκαν με επιτυχία!');
