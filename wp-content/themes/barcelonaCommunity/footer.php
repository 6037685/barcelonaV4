<footer class="site-footer">
    <div class="footer-top-border"></div>
    
    <div class="container footer-grid">
        <div class="footer-column">
            <div class="footer-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="BarcaForum Logo">
                <span class="logo-text">Barca<span>Forum</span></span>
            </div>
            <p class="footer-description">
                De grootste onafhankelijke community voor FC Barcelona fans. Praat mee over transfers, wedstrijden en de toekomst van onze club. <br><strong>Més que un Club.</strong>
            </p>
        </div>

        <div class="footer-column">
            <h3>Navigatie</h3>
            <ul class="footer-links">
                <li><a href="<?php echo home_url('/forums'); ?>">Forums Home</a></li>
                
                <?php if ( function_exists( 'bbp_get_active_topics_url' ) ) : ?>
                    <li><a href="<?php echo bbp_get_active_topics_url(); ?>">Actuele Discussies</a></li>
                <?php endif; ?>

                <?php if ( function_exists( 'um_get_core_page_url' ) ) : ?>
                    <li><a href="<?php echo um_get_core_page_url('members'); ?>">Ledenlijst</a></li>
                <?php else : ?>
                    <li><a href="<?php echo home_url('/leden'); ?>">Ledenlijst</a></li>
                <?php endif; ?>
                
                <li><a href="#">Huisregels</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Volg de Club</h3>
            <div class="footer-social">
                <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="footer-contact">Vragen? <br><a href="mailto:info@barcaforum.nl">Contacteer Support</a></p>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BarcaForum.nl - Gemaakt door fans, voor fans.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>