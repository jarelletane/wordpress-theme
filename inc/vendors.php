<?php
/**
 * inc/vendors.php
 *
 * One function per third-party library.
 * - Registers style/script (local file if present, otherwise CDN)
 * - Adds 'defer' to scripts by default
 * - Provides optional enqueue helpers
 *
 * Place local copies (if you want them) under /assets/vendor/
 *   e.g.  /assets/vendor/swiper-bundle.min.js
 *         /assets/vendor/swiper-bundle.min.css
 */

/* ---------------------------
 * Small helpers
 * ------------------------- */

/**
 * Resolve a local file (relative to stylesheet dir) or fall back to CDN.
 * Returns [ $src, $version ] where $version will use filemtime if local exists.
 */
function emoza_vendor_src( string $rel_path, string $cdn_url, ?string $version = null ): array {
    $abs = trailingslashit( get_stylesheet_directory() ) . ltrim( $rel_path, '/' );
    if ( file_exists( $abs ) ) {
        $src = trailingslashit( get_stylesheet_directory_uri() ) . ltrim( $rel_path, '/' );
        return [ $src, (string) filemtime( $abs ) ];
    }
    return [ $cdn_url, $version ?? null ];
}

/** Register a style with local→CDN fallback */
function emoza_register_style( string $handle, string $local_rel, string $cdn, array $deps = [], ?string $ver = null, string $media = 'all' ): void {
    if ( wp_style_is( $handle, 'registered' ) ) return;
    [ $src, $v ] = emoza_vendor_src( $local_rel, $cdn, $ver );
    wp_register_style( $handle, $src, $deps, $v, $media );
}

/** Register a script with local→CDN fallback (deferred by default) */
function emoza_register_script( string $handle, string $local_rel, string $cdn, array $deps = [], ?string $ver = null, bool $in_footer = true, bool $defer = true ): void {
    if ( wp_script_is( $handle, 'registered' ) ) return;
    [ $src, $v ] = emoza_vendor_src( $local_rel, $cdn, $ver );
    wp_register_script( $handle, $src, $deps, $v, $in_footer );
    if ( $defer && function_exists( 'wp_script_add_data' ) ) {
        wp_script_add_data( $handle, 'strategy', 'defer' );
    }
}

/* ---------------------------
 * Libraries (one per function)
 * ------------------------- */

/** Lenis (smooth scroll) */
function emoza_register_vendor_lenis( string $ver = '1.3.8' ): void {
    emoza_register_script(
        'lenis-js',
        'assets/vendor/lenis.min.js',
        "https://cdn.jsdelivr.net/npm/lenis@{$ver}/dist/lenis.min.js",
        []
    );
}
function emoza_enqueue_vendor_lenis(): void {
    emoza_register_vendor_lenis();
    wp_enqueue_script( 'lenis-js' );
}

/** Accordion (your custom) */
function emoza_register_vendor_accordion(): void {
    $url = trailingslashit( get_stylesheet_directory_uri() );
    // No CDN — purely local
    wp_register_script( 'accordion-js', $url . 'assets/js/accordion.js', [ 'jquery' ], null, true );
    if ( function_exists( 'wp_script_add_data' ) ) {
        wp_script_add_data( 'accordion-js', 'strategy', 'defer' );
    }
    wp_register_style( 'accordion-css', $url . 'assets/css/blocks/block-accordion.css', [], null );
}
function emoza_enqueue_vendor_accordion(): void {
    emoza_register_vendor_accordion();
    wp_enqueue_style( 'accordion-css' );
    wp_enqueue_script( 'accordion-js' );
}

/** Swiper (slider) */
function emoza_register_vendor_swiper( string $ver = '11.1.1' ): void {
    emoza_register_style(
        'swiper',
        'assets/vendor/swiper-bundle.min.css',
        "https://unpkg.com/swiper@{$ver}/swiper-bundle.min.css"
    );
    emoza_register_script(
        'swiper',
        'assets/vendor/swiper-bundle.min.js',
        "https://unpkg.com/swiper@{$ver}/swiper-bundle.min.js"
    );
}
function emoza_enqueue_vendor_swiper(): void {
    emoza_register_vendor_swiper();
    wp_enqueue_style( 'swiper' );
    wp_enqueue_script( 'swiper' );
}

/** AOS (Animate On Scroll) */
function emoza_register_vendor_aos( string $ver = '2.3.4' ): void {
    emoza_register_style(
        'aos-css',
        'assets/vendor/aos.css',
        "https://unpkg.com/aos@{$ver}/dist/aos.css"
    );
    emoza_register_script(
        'aos-js',
        'assets/vendor/aos.js',
        "https://unpkg.com/aos@{$ver}/dist/aos.js"
    );
}
function emoza_enqueue_vendor_aos(): void {
    emoza_register_vendor_aos();
    wp_enqueue_style( 'aos-css' );
    wp_enqueue_script( 'aos-js' );
}

/**
 * Select2 — NOTE: you listed two variants originally.
 * Keep ONE in your project to avoid confusion. Below are both, as separate handles.
 */

/** Select2 (stable 4.0.13 on cdnjs) */
function emoza_register_vendor_select2( string $ver = '4.0.13' ): void {
    emoza_register_style(
        'select2-css',
        'assets/vendor/select2.min.css',
        "https://cdnjs.cloudflare.com/ajax/libs/select2/{$ver}/css/select2.min.css"
    );
    emoza_register_script(
        'select2-js',
        'assets/vendor/select2.full.min.js',
        "https://cdnjs.cloudflare.com/ajax/libs/select2/{$ver}/js/select2.full.min.js",
        [ 'jquery' ]
    );
}
function emoza_enqueue_vendor_select2(): void {
    emoza_register_vendor_select2();
    wp_enqueue_style( 'select2-css' );
    wp_enqueue_script( 'select2-js' );
}

/** Select2 (4.1.0-rc.0 via jsDelivr) — alias you called "nice-select" */
function emoza_register_vendor_select2_rc( string $ver = '4.1.0-rc.0' ): void {
    emoza_register_style(
        'nice-select-css', // keep your original handle
        'assets/vendor/select2.rc.css',
        "https://cdn.jsdelivr.net/npm/select2@{$ver}/dist/css/select2.min.css"
    );
    emoza_register_script(
        'nice-select-js',
        'assets/vendor/select2.rc.js',
        "https://cdn.jsdelivr.net/npm/select2@{$ver}/dist/js/select2.min.js"
    );
}
function emoza_enqueue_vendor_select2_rc(): void {
    emoza_register_vendor_select2_rc();
    wp_enqueue_style( 'nice-select-css' );
    wp_enqueue_script( 'nice-select-js' );
}

/** jQuery.mb.YTPlayer */
function emoza_register_vendor_ytplayer( string $ver = '3.3.9' ): void {
    emoza_register_style(
        'ytplayer-css',
        'assets/vendor/jquery.mb.YTPlayer.min.css',
        "https://cdnjs.cloudflare.com/ajax/libs/jquery.mb.YTPlayer/{$ver}/css/jquery.mb.YTPlayer.min.css",
        [],
        $ver
    );
    emoza_register_script(
        'ytplayer-js',
        'assets/vendor/jquery.mb.YTPlayer.min.js',
        "https://cdnjs.cloudflare.com/ajax/libs/jquery.mb.YTPlayer/{$ver}/jquery.mb.YTPlayer.min.js",
        [ 'jquery' ],
        $ver
    );
}
function emoza_enqueue_vendor_ytplayer(): void {
    emoza_register_vendor_ytplayer();
    wp_enqueue_style( 'ytplayer-css' );
    wp_enqueue_script( 'ytplayer-js' );
}

/** Rellax (parallax) */
function emoza_register_vendor_rellax( string $ver = '1.12.1' ): void {
    emoza_register_script(
        'rellax-js',
        'assets/vendor/rellax.min.js',
        "https://cdn.jsdelivr.net/npm/rellax@{$ver}/rellax.min.js"
    );
}
function emoza_enqueue_vendor_rellax(): void {
    emoza_register_vendor_rellax();
    wp_enqueue_script( 'rellax-js' );
}