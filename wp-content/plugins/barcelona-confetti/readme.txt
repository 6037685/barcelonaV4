=== Barcelona Quotes ===
Contributors: Kishan
Tags: confetti, barcelona, quotes, user-registration, form
Requires at least: 6.0
Tested up to: 6.8
Stable tag: 1.0.0
License: GPLv2 or later

== Description ==

De Barcelona Quotes plugin voegt een feestelijk tintje toe aan je website. Wanneer een nieuwe gebruiker zich registreert, wordt er automatisch een inspirerende quote en een confetti-effect weergegeven op de gebruikerspagina.


=== functions ===

/ als iemand geregristreert is en klopt dan confetti
add_action( 'um_registration_complete', function( $user_id ) {
    update_user_meta( $user_id, 'needs_welcome_confetti', 'true' );
}, 10, 1 );

=== haal de confetti canva op ===
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('canvas-confetti', 'https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js', array(), null, false);
});

add_action('wp_footer', function() {
    === als ze niet ingelogd zijn doen we niks ===
    if ( ! is_user_logged_in() ) return;

    $user_id = get_current_user_id();
    $needs_confetti = get_user_meta( $user_id, 'needs_welcome_confetti', true );

    === is het waar dan zijn er quotes voor de regristratie ===
    if ( $needs_confetti === 'true' ) {
        delete_user_meta( $user_id, 'needs_welcome_confetti' );

        === hier kan je quotes aanpassen ===
        $quotes = [
            "¡BIENVENIDO! Més que un club! 🔵🔴",
            "Visca el Barça! Welkom bij de familie!",
            "Camp Nou juicht voor je aanmelding! 🏟️",
            "Nieuwe transfer gespot! Je bent nu lid! ⚽",
            "Força Barça! Je bent nu onderdeel van het team!"
        ];
        $random_quote = $quotes[array_rand($quotes)];
        ?>
== Installation ==

1. Upload de map `barcelona-quotes` naar de `/wp-content/plugins/` directory.
2. Activeer de plugin via het 'Plugins' menu in WordPress.
3. De plugin werkt direct na activatie bij nieuwe registraties.

== FAQ ==

= Kan ik de teksten aanpassen? =
Ja, je kunt de quotes handmatig aanpassen in het PHP-bestand van de plugin via een editor zoals VS Code. of wordpress site

= Werkt deze plugin met de nieuwste versie van WordPress? =
Zeker! De plugin is uitvoerig getest tot en met versie 6.8.