<?php
/*
Template Name: Services Page
Slug: /services
*/
get_header();
?>

<!-- HERO SECTION -->
<section class="hero" style="min-height: 400px;">
    <div class="container">
        <div class="hero-content">
            <h1>Οι Υπηρεσίες μας</h1>
            <p class="subtitle">Εξειδικευμένη παρακολούθηση για διαφορετικές ανάγκες</p>
        </div>
    </div>
</section>

<!-- SERVICES DETAILS -->
<section class="services-section">
    <div class="container">
        <h2 class="section-title">Θεραπευτικές Προσεγγίσεις</h2>
        
        <!-- Service 1 -->
        <div class="service-item" id="terapia">
            <div class="service-icon">👤</div>
            <div class="service-content">
                <h3>Ατομική Ψυχοθεραπεία</h3>
                <p>
                    Η ατομική ψυχοθεραπεία είναι ένας χώρος για να εξερευνήσετε τις προσωπικές σας αγωνίες, 
                    να κατανοήσετε τα συναισθήματά σας και να αναπτύξετε υγιείς τρόπους αντιμετώπισης. 
                    Εργάζομαι συνεργατικά μαζί σας για να δημιουργήσουμε νέα σχέδια και στόχους.
                </p>
                <p style="margin-top: 1rem; color: var(--accent-brown); font-weight: 500;">
                    Κατάλληλη για: Άγχος, κατάθλιψη, τραύματα, μεταβάσεις ζωής
                </p>
            </div>
        </div>

        <!-- Service 2 -->
        <div class="service-item" id="familiar">
            <div class="service-icon">👨‍👩‍👧‍👦</div>
            <div class="service-content">
                <h3>Οικογενειακή Ψυχοθεραπεία</h3>
                <p>
                    Η οικογενειακή θεραπεία εστιάζει στη δυναμική της οικογένειας και στις σχέσεις μεταξύ των μελών της. 
                    Βοηθώ τις οικογένειες να ξεπεράσουν τις δυσκολίες, να βελτιώσουν την επικοινωνία 
                    και να ενισχύσουν τα δεσμά τους.
                </p>
                <p style="margin-top: 1rem; color: var(--accent-brown); font-weight: 500;">
                    Κατάλληλη για: Οικογενειακές συγκρούσεις, επικοινωνία, σχεσιακές δυναμικές
                </p>
            </div>
        </div>

        <!-- Service 3 -->
        <div class="service-item" id="casal">
            <div class="service-icon">💑</div>
            <div class="service-content">
                <h3>Ψυχοθεραπεία Ζευγαριού</h3>
                <p>
                    Η θεραπεία ζευγαριών βοηθάει τα ζευγάρια να ξεπεράσουν τις προκλήσεις της σχέσης τους, 
                    να ενισχύσουν την εμπιστοσύνη και την ακρόαση και να επανασυνδεθούν σε βαθύ επίπεδο. 
                    Δημιουργώ ένα ασφαλές περιβάλλον για ανοιχτή διάλογο.
                </p>
                <p style="margin-top: 1rem; color: var(--accent-brown); font-weight: 500;">
                    Κατάλληλη για: Δυσκολίες επικοινωνίας, κρίσεις, επανασύνδεση
                </p>
            </div>
        </div>

        <!-- Service 4 -->
        <div class="service-item" id="infantil">
            <div class="service-icon">👧</div>
            <div class="service-content">
                <h3>Παιδική Ψυχοθεραπεία</h3>
                <p>
                    Η παιδική ψυχοθεραπεία χρησιμοποιεί παιχνίδι, τέχνη και ομιλία για να βοηθήσει τα παιδιά 
                    να εκφράσουν τα συναισθήματά τους και να ξεπεράσουν τις δυσκολίες. 
                    Εργάζομαι στενά με τους γονείς για σύνολο υποστήριξης.
                </p>
                <p style="margin-top: 1rem; color: var(--accent-brown); font-weight: 500;">
                    Κατάλληλη για: Συναισθηματικές δυσκολίες, συμπεριφορικά προβλήματα, μάθηση
                </p>
            </div>
        </div>
    </div>
</section>

<!-- PRICING SECTION -->
<section style="background: var(--light-cream);">
    <div class="container">
        <h2 class="section-title">Τιμές και Πληροφορίες</h2>
        <p class="section-subtitle">Διάφορα σχέδια για τις ανάγκες σας</p>

        <div class="cards-grid">
            <div class="card" style="text-align: center;">
                <h3>Ατομική Συνεδρία</h3>
                <p style="font-size: 1.8rem; color: var(--accent-brown); margin: 1rem 0; font-weight: bold;">€ 60,00</p>
                <p style="color: #999; margin-bottom: 1rem;">60 λεπτά</p>
                <ul style="list-style: none; text-align: left; margin: 1rem 0;">
                    <li style="padding: 0.5rem 0;">✓ Προσωπική παρακολούθηση</li>
                    <li style="padding: 0.5rem 0;">✓ Επαγγελματικό απόρρητο</li>
                    <li style="padding: 0.5rem 0;">✓ Θεραπευτικό σχέδιο</li>
                </ul>
                <a href="<?php echo home_url('/contact'); ?>" class="btn" style="width: 100%; text-align: center; margin-top: 1rem;">Κλείστε Ραντεβού</a>
            </div>

            <div class="card" style="text-align: center; border-top-color: var(--gold-accent); transform: scale(1.05);">
                <p style="background: var(--gold-accent); color: white; padding: 0.5rem; border-radius: 20px; display: inline-block; margin-bottom: 1rem; font-size: 0.9rem;">ΔΗΜΟΦΙΛΈΣ</p>
                <h3>Μηνιαίο Πακέτο</h3>
                <p style="font-size: 1.8rem; color: var(--accent-brown); margin: 1rem 0; font-weight: bold;">€ 200,00</p>
                <p style="color: #999; margin-bottom: 1rem;">4 συνεδρίες/μήνα</p>
                <ul style="list-style: none; text-align: left; margin: 1rem 0;">
                    <li style="padding: 0.5rem 0;">✓ Εβδομαδιαίες συνεδρίες</li>
                    <li style="padding: 0.5rem 0;">✓ Εξοικονόμηση 17%</li>
                    <li style="padding: 0.5rem 0;">✓ Συνεχής υποστήριξη</li>
                </ul>
                <a href="<?php echo home_url('/contact'); ?>" class="btn" style="width: 100%; text-align: center; margin-top: 1rem;">Κλείστε Ραντεβού</a>
            </div>

            <div class="card" style="text-align: center;">
                <h3>Οικογενειακή Συνεδρία</h3>
                <p style="font-size: 1.8rem; color: var(--accent-brown); margin: 1rem 0; font-weight: bold;">€ 80,00</p>
                <p style="color: #999; margin-bottom: 1rem;">60 λεπτά</p>
                <ul style="list-style: none; text-align: left; margin: 1rem 0;">
                    <li style="padding: 0.5rem 0;">✓ Έως 4 άτομα</li>
                    <li style="padding: 0.5rem 0;">✓ Οικογενειακή δυναμική</li>
                    <li style="padding: 0.5rem 0;">✓ Στρατηγικές επικοινωνίας</li>
                </ul>
                <a href="<?php echo home_url('/contact'); ?>" class="btn" style="width: 100%; text-align: center; margin-top: 1rem;">Κλείστε Ραντεβού</a>
            </div>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 3rem; border-left: 4px solid var(--accent-brown);">
            <h3 style="color: var(--dark-brown); margin-bottom: 1rem;">Σημαντικές Πληροφορίες</h3>
            <ul style="list-style: none;">
                <li style="padding: 0.5rem 0;">• <strong>Πρώτη συνεδρία:</strong> Δωρεάν αξιολόγηση (30 λεπτά) για να γνωρίσουμε τις ανάγκες σας</li>
                <li style="padding: 0.5rem 0;">• <strong>Ακύρωση:</strong> Ελάχιστο 24 ώρες πρώτα</li>
                <li style="padding: 0.5rem 0;">• <strong>Ιδιωτικότητα:</strong> Όλες οι συνεδρίες είναι 100% εμπιστευτικές</li>
                <li style="padding: 0.5rem 0;">• <strong>Ευελιξία:</strong> Προσφέρουμε ευέλικτο ωράριο για την ευκολία σας</li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background: linear-gradient(135deg, var(--accent-brown) 0%, #9B8B7E 100%); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Έτοιμοι να ξεκινήσετε;</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">Επικοινωνήστε για να κλείσετε την πρώτη συνεδρία σας</p>
        <a href="<?php echo home_url('/contact'); ?>" class="btn" style="background: white; color: var(--accent-brown);">Κλείστε Ραντεβού</a>
    </div>
</section>
    </div>
</section>

<?php get_footer(); ?>
