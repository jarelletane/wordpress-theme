<?php
// Theme setup and enqueue
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','gallery','caption','style','script']);
    add_theme_support('editor-styles');

    register_nav_menus([
        'primary' => __('Primary Menu', 'wordpress-theme'),
        'footer-1'  => __('Footer Menu 1', 'wordpress-theme'),
        'footer-2'  => __('Footer Menu 2', 'wordpress-theme'),
        'footer-3'  => __('Footer Menu 3', 'wordpress-theme'),
        'footer-bottom'  => __('Footer Menu Bottom', 'wordpress-theme'),
    ]);
});

add_action('widgets_init', function () {
    register_sidebar([
        'name'          => __('Primary Sidebar', 'wordpress-theme'),
        'id'            => 'primary',
        'before_widget' => '<section class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
});

/**
 * Enqueue Vite-built assets (dev server if running).
 * Loads Tailwind bundle first, then app JS.
 */
add_action('wp_enqueue_scripts', function () {
    if (wordpress-theme_vite_dev_running()) {
        wordpress-theme_vite_enqueue_dev();
        return;
    }
    if ($tw = wordpress-theme_vite_asset('tailwind','css')) {
        wp_enqueue_style('wordpress-theme-tailwind', $tw, [], null);
    }
    if ($js = wordpress-theme_vite_asset('app','js')) {
        wp_enqueue_script('wordpress-theme-app', $js, [], null, true);
    }
}, 20);

add_filter('script_loader_tag', function ($tag, $handle, $src) {
    // add any block handles you enqueue as ESM:
    $module_handles = ['wordpress-theme-app','wordpress-theme-hero','wordpress-theme-cta'];
    if (in_array($handle, $module_handles, true)) {
        return str_replace('<script ', '<script type="module" ', $tag);
    }
    return $tag;
}, 10, 3);


// Site Logo to your theme
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
  
    // Enable Site Logo
    add_theme_support('custom-logo', [
      'height'               => 120,   // suggested, not enforced when flex-*
      'width'                => 400,
      'flex-height'          => true,
      'flex-width'           => true,
      'unlink-homepage-logo' => true,  // logo not linked when on homepage
    ]);
  
    add_theme_support('editor-styles'); // optional, already in your theme
  });

  // Save JSON to child theme
add_filter('acf/settings/save_json', function ($path) {
    return get_stylesheet_directory() . '/acf-json';
});

// Load JSON: child first, then parent (optional)
add_filter('acf/settings/load_json', function ($paths) {
    $paths = []; // reset default
    $paths[] = get_stylesheet_directory() . '/acf-json';
    $paths[] = get_template_directory() . '/acf-json'; // parent theme fallback
    return $paths;
});


  

 