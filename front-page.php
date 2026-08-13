<?php
/*
Template Name: Home Page
*/
get_header();
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1><?php bloginfo('name'); ?></h1>
            <p class="subtitle">Καλώς ήρθατε στο χώρο της φροντίδας και μετασχηματισμού</p>
            <div style="margin-top: 2rem;">
                <a href="<?php echo home_url('/services'); ?>" class="btn">Μάθετε τις Υπηρεσίες μας</a>
                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-secondary" style="margin-left: 1rem;">Κλείστε ένα Ραντεβού</a>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT PREVIEW SECTION -->
<section style="background: white;">
    <div class="container">
        <h2 class="section-title">Σχετικά με την Πρακτική</h2>
        <p class="section-subtitle">Επαγγελματική παρακολούθηση με ανθρωποκεντρική προσέγγιση</p>
        
        <div class="cards-grid">
            <div class="card">
                <div class="service-icon">🎯</div>
                <h3>Προσεκτική Ακρόαση</h3>
                <p>Παρέχω ένα ασφαλές περιβάλλον όπου οι σκέψεις και τα συναισθήματά σας εκτιμώνται και κατανοούνται πλήρως.</p>
            </div>
            <div class="card">
                <div class="service-icon">💪</div>
                <h3>Ενδυνάμωση</h3>
                <p>Σας βοηθώ να ανακαλύψετε τα δικά σας δυνατά σημεία και να αναπτύξετε τα εργαλεία για θετικές αλλαγές.</p>
            </div>
            <div class="card">
                <div class="service-icon">🌱</div>
                <h3>Προσωπική Ανάπτυξη</h3>
                <p>Η ψυχοθεραπεία είναι μια διαδικασία αυτογνωσίας που οδηγεί σε μεγαλύτερη ευτυχία και εκπλήρωση.</p>
            </div>
        </div>
    </div>
</section>

<!-- BIOGRAPHY PREVIEW SECTION -->
<section class="bio-preview">
    <div class="container">
        <div class="bio-preview-container">
            <div class="bio-preview-image">
                <img src="https://via.placeholder.com/400x500?text=Ψυχολόγος" alt="Φωτογραφία Ψυχολόγου" />
            </div>
            <div class="bio-preview-content">
                <h2>Σχετικά με εμένα</h2>
                <p>Είμαι ψυχολόγος με πάνω από 10 χρόνια εμπειρίας στη δημοσίας και ιδιωτική ψυχολογική φροντίδα. Η πρακτική μου εστιάζεται στη θεραπεία ανθρώπων που αντιμετωπίζουν άγχος, κατάθλιψη, σχεσιακά προβλήματα και αναζητούν προσωπική ανάπτυξη.</p>
                <p>Πιστεύω ότι κάθε άτομο έχει τη δυναμικότητα για αλλαγή και ίασης. Λειτουργώ ως ευαίσθητη, έμπειρη συνεργάτης στο ταξίδι σας προς το καλύτερο εαυτό σας.</p>
                <a href="<?php echo home_url('/biography'); ?>" class="btn">Μάθετε Περισσότερα</a>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE SECTION -->
<section style="background: linear-gradient(135deg, #F5F3F0 0%, #E8E8E0 100%);">
    <div class="container">
        <h2 class="section-title">Γιατί να μας επιλέξετε;</h2>
        <p class="section-subtitle">Κατανόηση, επαγγελματισμός και αφοσίωση</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 3rem;">
            <div class="card">
                <h3>✓ Εξειδικευμένη Κατάρτιση</h3>
                <p>Συνεχής κατάρτιση σε διάφορες θεραπευτικές προσεγγίσεις για καλύτερη εξυπηρέτηση των αναγκών σας.</p>
            </div>
            <div class="card">
                <h3>✓ Εμπιστευτικότητα</h3>
                <p>Ασφαλές και εμπιστευτικό περιβάλλον, όπου κάθε συνεδρία προστατεύεται από αυστηρό επαγγελματικό απόρρητο.</p>
            </div>
            <div class="card">
                <h3>✓ Προσβασιμότητα</h3>
                <p>Ευέλικτο ωράριο και άνετος χώρος, διευκολύνοντας την πρόσβαση σε ποιοτική ψυχολογική φροντίδα.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section style="background: linear-gradient(135deg, var(--accent-brown) 0%, #9B8B7E 100%); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Έτοιμοι να ξεκινήσετε το ταξίδι σας;</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.95;">Επικοινωνήστε και κλείστε ένα αρχικό ραντεβού χωρίς υποχρέωση</p>
        <a href="<?php echo home_url('/contact'); ?>" class="btn" style="background: white; color: var(--accent-brown);">Επικοινωνία</a>
    </div>
</section>

<?php get_footer(); ?>
