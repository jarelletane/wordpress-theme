<?php 
add_action('init', function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
});

/**
 * 1) Remove Emoza panels/sections/controls from the Customizer.
 *    Uses a case-insensitive match on IDs containing "emoza".
 */
add_action('customize_register', function ($wp_customize) {

    foreach ($wp_customize->panels() as $id => $panel) {
        if (preg_match('/emoza/i', $id)) {
            $wp_customize->remove_panel($id);
        }
    }

    foreach ($wp_customize->sections() as $id => $section) {
        if (preg_match('/emoza/i', $id)) {
            $wp_customize->remove_section($id);
        }
    }

    foreach ($wp_customize->controls() as $id => $control) {
        if (preg_match('/emoza/i', $id)) {
            $wp_customize->remove_control($id);
        }
    }

}, 999); // run late so Emoza has already registered things

/**
 * 2) Block direct deep links like:
 *    /wp-admin/customize.php?autofocus[section]=emoza_section_hb_wrapper
 */
add_action('load-customize.php', function () {
    $hit_emoza = false;

    // Check autofocus params safely
    $autofocus = isset($_GET['autofocus']) && is_array($_GET['autofocus']) ? $_GET['autofocus'] : [];

    foreach (['panel', 'section', 'control'] as $k) {
        if (!empty($autofocus[$k]) && preg_match('/emoza/i', (string) $autofocus[$k])) {
            $hit_emoza = true;
            break;
        }
    }

    // Also check for common Emoza query args (defensive)
    foreach ($_GET as $key => $val) {
        if (preg_match('/emoza/i', (string) $key) || preg_match('/emoza/i', (string) $val)) {
            $hit_emoza = true;
            break;
        }
    }

    if ($hit_emoza) {
        // Redirect to Customizer home with clean query (or bail out—choose your poison)
        wp_safe_redirect(admin_url('customize.php'));
        exit;
    }
});

/**
 * 3) Remove Emoza items from Appearance submenu (e.g. Starter Sites, Templates Builder, Settings).
 *    We don't know exact slugs, so we filter by menu title containing "Emoza".
 */
add_action('admin_menu', function () {
    global $submenu;

    if (!isset($submenu['themes.php']) || !is_array($submenu['themes.php'])) {
        return;
    }

    foreach ($submenu['themes.php'] as $idx => $item) {
        // $item = [0 => title, 1 => capability, 2 => slug, 3 => page title]
        $title = isset($item[0]) ? wp_strip_all_tags($item[0]) : '';
        if ($title && preg_match('/emoza/i', $title)) {
            unset($submenu['themes.php'][$idx]);
        }
    }
}, 999);

/**
 * 4) (Optional but handy) Hide “Go To Customizer” buttons on Emoza Welcome screen via CSS.
 *    This is a visual fallback in case any links remain.
 */
add_action('admin_head', function () {
    // Only on Appearance screens (themes.php) and Emoza welcome pages (best-effort)
    $screen = get_current_screen();
    if (!$screen) return;

    if (in_array($screen->id, ['appearance_page_emoza', 'themes', 'appearance_page_emoza-welcome'], true)) {
        echo '<style>
            a[href*="customize.php"][class*="button"],
            .emoza-card a[href*="customize.php"],
            .notice a[href*="customize.php"] { display: none !important; }
        </style>';
    }
});

/**
 * 5) (Optional) Remove Admin Bar “Customize” dropdown entries that may be registered by Emoza.
 *    This does NOT remove the core Customize node entirely—only cleans Emoza-specific additions if they exist.
 */
add_action('admin_bar_menu', function ($bar) {
    // If Emoza adds admin bar nodes with IDs containing "emoza", remove them.
    foreach ((array) $bar->get_nodes() as $node) {
        if (!empty($node->id) && preg_match('/emoza/i', $node->id)) {
            $bar->remove_node($node->id);
        }
    }
}, 999);

/**
 * 1) Redirect users away if they try to access the Emoza Dashboard directly.
 */
add_action('admin_init', function () {
    if (isset($_GET['page']) && $_GET['page'] === 'emoza-dashboard') {
        // redirect to admin home or Appearance
        wp_safe_redirect(admin_url('index.php'));
        exit;
    }
});

/**
 * 2) Remove the Emoza Dashboard menu item (if present).
 */
add_action('admin_menu', function () {
    remove_menu_page('emoza-dashboard'); // top-level
    remove_submenu_page('themes.php', 'emoza-dashboard'); // if it’s under Appearance
}, 999);

// Remove support for comments & trackbacks in all post types
add_action('admin_init', function () {
    foreach (get_post_types() as $type) {
        if (post_type_supports($type, 'comments')) {
            remove_post_type_support($type, 'comments');
            remove_post_type_support($type, 'trackbacks');
        }
    }
});

// Close comments and pings on the front end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove Comments menu from admin
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Redirect if someone tries to access Comments page
add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'edit-comments.php') {
        wp_safe_redirect(admin_url()); exit;
    }
});

// Remove Comments from Admin Bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});

// disable all default WordPress blocks (core blocks)