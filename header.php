<?php

/**
 * @package byvex-woocommerce-starter
 */

$site_url = get_stylesheet_directory_uri();
$custom_logo_id = get_theme_mod('custom_logo');

$header_icon = get_field('header_icon', 'option');
$logo = wp_get_attachment_image_src($custom_logo_id, 'full');
$phone = get_field('phone', 'option');
$phone_clean = preg_replace('/\s+/', '', $phone);

$enable_lp = get_field('enable_lp', 'options');

$menu_name = 'primary-menu';
$menu = wp_get_nav_menu_object($menu_name);
$show_menu = !$enable_lp && $menu;
$contact_url = get_field('contact', 'option');

$button_text_header = get_field('button_text_header', 'option');

$posts_page = wordpress-theme_get_posts_page();
$posts_page_id    = $posts_page['id'];
$posts_page_title = $posts_page['title'];
$posts_page_url   = $posts_page['url'];
?>
<!doctype html>
<html <?php language_attributes(); ?> class="h-100">

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div id="page-top" class="anchor-link"></div>
    <?php wp_body_open(); ?>
    <div id="page" class="site">
        <header class="menu-header">
            <div class="container container-inner flex items-center justify-between">
                <div class="header-left">
                    <?php
                    if ($logo) {
                        echo '<a class="logo block py-7" href="' . esc_url(home_url('/')) . '">
                                <img src="' . esc_url($logo[0]) . '" alt="' . esc_attr(get_bloginfo('name')) . '">
                            </a>';
                    }
                    ?>
                </div>
                <div class="header-right<?php echo $show_menu ? ' xl:pt-5' : null; ?>">
                    <div class="flex items-center">
                        <?php echo $button_text_header ? '<a class="btn btn-brand large hidden xl:inline-block header-button" href="tel:'.$phone_clean.'">'.$button_text_header.'</a>' : null; ?>
                        <?php echo $phone ? '<a href="tel:'.$phone_clean.'" class="xl:ms-10 flex items-center !no-underline text-[18px] xl:text-[46px] text-brand font-black"><img width="52" height="52" class="w-[32px] xl:w-[52px]" src="'.esc_url( get_theme_file_uri('src/assets/images/phone-icon-circle.svg') ).'"><span class="ms-3 xl:ms-5">'.$phone.'</span></a>' : null; ?>
                    </div>
                    <?php                        
                    if ($show_menu) { ?>
                    <div class="header-right hidden xl:flex justify-end">
                        <div class="header-right-bottom self-baseline">
                            <?php                        
                                wp_nav_menu(array(
                                    'menu' => $menu->term_id,
                                    'menu_class' => 'primary-menu',
                                    'container' => 'nav',
                                    'container_class' => 'primary-menu-container'
                                ));
                            ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <?php                        
                    if ($show_menu) { ?>
                <div class="mobile-menu-icon-outer items-center block xl:hidden">
                    <button id="mobile-menu-icon" aria-expanded="false" class="ms-3">
                        <span></span><span></span><span></span>
                    </button>
                </div>
                <?php } ?>
            </div>

            <?php if ($show_menu) { ?>
            <div class="mobile-menu">
                <div class="container">
                    <?php
                        wp_nav_menu(array(
                            'menu' => $menu->term_id,
                            'menu_class' => 'primary-menu-mob',
                            'container' => 'nav',
                            'container_class' => 'mobile-menu-container'
                        ));
                    ?>
                </div>
            </div>
            <?php } ?>
        </header>

        <div id="content" class="site-content">
            <div id="primary" class="content-area">
                <main id="main" class="site-main" role="main">