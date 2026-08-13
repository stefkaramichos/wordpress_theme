<?php
/*
Template Name: Contact Page
Slug: /contact
*/
get_header();
?>

<!-- HERO SECTION -->
<section class="hero" style="min-height: 400px;">
    <div class="container">
        <div class="hero-content">
            <h1>Επικοινωνήστε</h1>
            <p class="subtitle">Είμαι εδώ για να σας ακούσω και να σας βοηθήσω</p>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
    <div class="container">
        <div class="contact-container">
            <div class="contact-info">
                <h2 style="color: var(--dark-brown); font-size: 1.8rem; margin-bottom: 2rem;">Στοιχεία Επικοινωνίας</h2>

                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h3>Διεύθυνση</h3>
                        <p>Οδός Κέντρο, 123 - Γραφείο 456<br>Πόλη, Κρήτη - 12345-678</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">📱</div>
                    <div>
                        <h3>Τηλέφωνο</h3>
                        <p><a href="tel:+30111222222222" style="color: white; text-decoration: none;">+30 (111) 222-222-22</a></p>
                        <p><a href="tel:+301113456789" style="color: rgba(255,255,255,0.8); text-decoration: none;">+30 (111) 345-6789</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div>
                        <h3>Email</h3>
                        <p><a href="mailto:contact@psychology.gr" style="color: white; text-decoration: none;">contact@psychology.gr</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">🕐</div>
                    <div>
                        <h3>Ωράριο Λειτουργίας</h3>
                        <p><strong>Δευτέρα έως Παρασκευή:</strong> 9:00 - 19:00</p>
                        <p><strong>Σάββατο:</strong> 9:00 - 13:00</p>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding: 2rem; background: rgba(255,255,255,0.1); border-radius: 10px; border-left: 4px solid white;">
                    <h3 style="margin-bottom: 1rem;">Γρήγορη Απάντηση</h3>
                    <p>
                        Απαντάμε σε όλα τα μηνύματα εντός 24 ωρών. 
                        Για επείγοντα θέματα, επικοινωνήστε απευθείας τηλεφωνικά.
                    </p>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div>
                <h2 style="color: var(--dark-brown); font-size: 1.8rem; margin-bottom: 1.5rem;">Στείλτε ένα Μήνυμα</h2>
                
                <form method="POST" class="contact-form" action="<?php echo admin_url('admin-ajax.php'); ?>" id="contactForm">
                    <input type="hidden" name="action" value="send_contact_form">
                    <?php wp_nonce_field('contact_form_nonce', 'contact_nonce'); ?>

                    <div class="form-group">
                        <label for="name">Πλήρες Όνομα*</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email*</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Τηλέφωνο</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="subject">Θέμα*</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label for="service">Τύπος Υπηρεσίας</label>
                        <select id="service" name="service" style="padding: 0.8rem; border: 2px solid #E0E0E0; border-radius: 5px; font-family: inherit;">
                            <option value="">-- Επιλέξτε μια επιλογή --</option>
                            <option value="individual">Ατομική Ψυχοθεραπεία</option>
                            <option value="casal">Ψυχοθεραπεία Ζευγαριού</option>
                            <option value="familiar">Οικογενειακή Ψυχοθεραπεία</option>
                            <option value="infantil">Παιδική Ψυχοθεραπεία</option>
                            <option value="outro">Άλλο</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Μήνυμα*</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>

                    <div style="padding: 1rem; background: var(--light-cream); border-radius: 5px; font-size: 0.9rem; color: #666; margin-bottom: 1.5rem;">
                        <input type="checkbox" id="privacy" name="privacy" required> 
                        <label for="privacy" style="display: inline; margin: 0;">
                            Συμφωνώ με την πολιτική απορρήτου και εξουσιοδοτώ την επεξεργασία των προσωπικών δεδομένων μου
                        </label>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; text-align: center;">Αποστολή Μηνύματος</button>
                </form>

                <p style="margin-top: 1rem; color: #999; font-size: 0.9rem;">
                    * Υποχρεωτικά πεδία
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section style="background: white; padding: 4rem 0;">
    <div class="container">
        <h2 class="section-title">Συχνές Ερωτήσεις</h2>
        <p class="section-subtitle">Απαντήσεις σε κοινές ερωτήσεις</p>

        <div style="max-width: 800px; margin: 3rem auto;">
            <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid #E0E0E0; border-radius: 8px; cursor: pointer;">
                <summary style="color: var(--dark-brown); font-weight: 500; font-size: 1.1rem;">
                    Πώς κλείνω την πρώτη συνεδρία μου;
                </summary>
                <p style="margin-top: 1rem; color: #666; line-height: 1.6;">
                    Μπορείτε να κλείσετε ραντεβού μέσω της φόρμας παραπάνω, αποστέλλοντας ένα email στο contact@psychology.gr, 
                    ή καλώντας τηλεφωνικά. Θα κάνουμε μια αρχική αξιολόγηση για να κατανοήσουμε καλύτερα τις ανάγκες σας.
                </p>
            </details>

            <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid #E0E0E0; border-radius: 8px; cursor: pointer;">
                <summary style="color: var(--dark-brown); font-weight: 500; font-size: 1.1rem;">
                    Ποια είναι η τιμή της συνεδρίας;
                </summary>
                <p style="margin-top: 1rem; color: #666; line-height: 1.6;">
                    Οι τιμές ποικίλλουν ανάλογα με τον τύπο υπηρεσίας. Η ατομική συνεδρία κοστίζει €60. 
                    Προσφέρουμε μηνιαία πακέτα και εκπτώσεις για μακροπρόθεσμες δεσμεύσεις. Επικοινωνήστε για περισσότερες λεπτομέρειες.
                </p>
            </details>

            <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid #E0E0E0; border-radius: 8px; cursor: pointer;">
                <summary style="color: var(--dark-brown); font-weight: 500; font-size: 1.1rem;">
                    Πόσες συνεδρίες πρέπει να κάνω;
                </summary>
                <p style="margin-top: 1rem; color: #666; line-height: 1.6;">
                    Η συχνότητα και διάρκεια της παρακολούθησης ποικίλουν ανά άτομο. Στην πρώτη συνεδρία, 
                    θα συζητήσουμε τους στόχους σας και θα καθορίσουμε ένα κατάλληλο θεραπευτικό σχέδιο.
                </p>
            </details>

            <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid #E0E0E0; border-radius: 8px; cursor: pointer;">
                <summary style="color: var(--dark-brown); font-weight: 500; font-size: 1.1rem;">
                    Είναι εμπιστευτική η παρακολούθησή μου;
                </summary>
                <p style="margin-top: 1rem; color: #666; line-height: 1.6;">
                    Ναι, απολύτως και πλήρως. Όλες οι πληροφορίες που μοιράζονται κατά τη διάρκεια των συνεδριών μας 
                    προστατεύονται από το επαγγελματικό απόρρητο που προβλέπεται στον κώδικα δεοντολογίας της ψυχολογίας.
                </p>
            </details>

            <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid #E0E0E0; border-radius: 8px; cursor: pointer;">
                <summary style="color: var(--dark-brown); font-weight: 500; font-size: 1.1rem;">
                    Πώς λειτουργεί η ακύρωση συνεδριών;
                </summary>
                <p style="margin-top: 1rem; color: #666; line-height: 1.6;">
                    Ζητάμε ακύρωση τουλάχιστον 24 ώρες νωρίτερα. Ακυρώσεις που γίνονται λιγότερο από 24 ώρες 
                    μπορεί να υπόκεινται στη χρέωση της συνεδρίας.
                </p>
            </details>

            <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid #E0E0E0; border-radius: 8px; cursor: pointer;">
                <summary style="color: var(--dark-brown); font-weight: 500; font-size: 1.1rem;">
                    Προσφέρετε ηλεκτρονικές συνεδρίες;
                </summary>
                <p style="margin-top: 1rem; color: #666; line-height: 1.6;">
                    Ναι, προσφέρουμε συνεδρίες τόσο δια ζώσης όσο και διαδικτυακές μέσω βιντεοκλήσης. 
                    Επιλέξτε την τρόπο που ταιριάζει καλύτερα στο τρόπο ζωής σας.
                </p>
            </details>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section style="background: linear-gradient(135deg, var(--accent-brown) 0%, #9B8B7E 100%); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Έτοιμοι να ξεκινήσετε;</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">Μη διστάσετε να επικοινωνήσετε. Είμαι εδώ για να σας βοηθήσω.</p>
        <a href="tel:+30111222222222" class="btn" style="background: white; color: var(--accent-brown); margin-right: 1rem;">Καλέστε Τώρα</a>
        <a href="#contactForm" class="btn btn-secondary">Στείλτε Μήνυμα</a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const details = document.querySelectorAll('details');
    details.forEach(detail => {
        detail.addEventListener('click', function() {
            details.forEach(d => {
                if (d !== this) d.open = false;
            });
        });
    });

    // Handle form submission
    const form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic validation
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const message = document.getElementById('message').value;
            
            if (!name || !email || !message) {
                alert('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            // Here you would typically send the form data to your server
            console.log('Form submitted:', {
                name: name,
                email: email,
                message: message
            });
            
            alert('Obrigado! Sua mensagem foi enviada com sucesso. Entraremos em contato em breve.');
            form.reset();
        });
    }
});
</script>

<?php get_footer(); ?>
