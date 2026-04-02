<?php
/**
 * Plugin Name: Regristreren celebreation
 * plugin url: http://localhost:8080/user/
 * Description: Vuurt confetti wanneer je regristreert
 * Version: 1.0
 * Author: kishan
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// als iemand geregristreert is en klopt dan confetti
add_action( 'um_registration_complete', function( $user_id ) {
    update_user_meta( $user_id, 'needs_welcome_confetti', 'true' );
}, 10, 1 );

// haal de confetti canva op
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('canvas-confetti', 'https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js', array(), null, false);
});

add_action('wp_footer', function() {
    // als ze niet ingelogd zijn doen we niks
    if ( ! is_user_logged_in() ) return;

    $user_id = get_current_user_id();
    $needs_confetti = get_user_meta( $user_id, 'needs_welcome_confetti', true );

    // is het waar dan zijn er quotes voor de regristratie
    if ( $needs_confetti === 'true' ) {
        delete_user_meta( $user_id, 'needs_welcome_confetti' );

        $quotes = [
            "¡BIENVENIDO! Més que un club! 🔵🔴",
            "Visca el Barça! Welkom bij de familie!",
            "Camp Nou juicht voor je aanmelding! 🏟️",
            "Nieuwe transfer gespot! Je bent nu lid! ⚽",
            "Força Barça! Je bent nu onderdeel van het team!"
        ];
        $random_quote = $quotes[array_rand($quotes)];
        ?>
        
        <div id="barca-toast" style="display:none; position:fixed; top:25%; left:50%; transform:translateX(-50%); background:linear-gradient(135deg, #004d98 0%, #a50044 100%); color:#edbb00; padding:25px 45px; border-radius:12px; font-size:26px; font-weight:900; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.7); z-index:999999; border:3px solid #edbb00; font-family:'Arial Black', sans-serif; text-transform:uppercase; width: 90%; max-width: 500px;">
            <?php echo $random_quote; ?>
        </div>

        <script type="text/javascript">
        (function() {
            setTimeout(function() {
                const toast = document.getElementById('barca-toast');
                if(toast) toast.style.display = 'block';

                var duration = 4 * 1000;
                var animationEnd = Date.now() + duration;
                var colors = ['#004d98', '#a50044', '#edbb00'];

                (function frame() {
                    confetti({ particleCount: 7, angle: 60, spread: 55, origin: { x: 0, y: 0.8 }, colors: colors });
                    confetti({ particleCount: 7, angle: 120, spread: 55, origin: { x: 1, y: 0.8 }, colors: colors });
                    if (Date.now() < animationEnd) { requestAnimationFrame(frame); }
                }());

                setTimeout(function() {
                    if(toast) {
                        toast.style.transition = "opacity 1s ease";
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 1000);
                    }
                }, 5000);
            }, 1000); 
        })();
        </script>
        <?php
    }
});