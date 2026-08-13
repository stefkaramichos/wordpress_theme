    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php bloginfo('name'); ?></h3>
                    <p><?php bloginfo('description'); ?></p>
                </div>
                <div class="footer-section">
                    <h3>Υπηρεσίες</h3>
                    <ul style="list-style: none;">
                        <li><a href="<?php echo home_url('/services'); ?>#terapia">Ατομική Ψυχοθεραπεία</a></li>
                        <li><a href="<?php echo home_url('/services'); ?>#familiar">Οικογενειακή Ψυχοθεραπεία</a></li>
                        <li><a href="<?php echo home_url('/services'); ?>#casal">Ψυχοθεραπεία Ζευγαριών</a></li>
                        <li><a href="<?php echo home_url('/services'); ?>#infantil">Παιδική Ψυχοθεραπεία</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Επικοινωνία</h3>
                    <p>📍 Τοποθεσία: Κέντρο της Πόλης</p>
                    <p>📱 Τηλέφωνο: (11) 99999-9999</p>
                    <p>✉️ Email: contact@psychology.gr</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Όλα τα δικαιώματα διατηρούνται.</p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
