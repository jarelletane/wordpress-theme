<?php 
add_action('acf/init', function () {
    wordpress-theme_register_acf_block([
        'slug'  => 'text-content',
        'title' => __('Text with Content', 'wordpress-theme'),
        'icon'  => 'text',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'cta',
        'title' => __('CTA', 'wordpress-theme'),
        'icon'  => 'cta',
    ]);

    // wordpress-theme_register_acf_block([
    //     'slug'  => 'get-in-touch',
    //     'title' => __('Get in Touch', 'wordpress-theme'),
    //     'icon'  => 'get-in-touch',
    // ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'banner',
        'title' => __('Banner', 'wordpress-theme'),
        'icon'  => 'banner',
    ]);

    // wordpress-theme_register_acf_block([
    //     'slug'  => 'statistics',
    //     'title' => __('Statistics', 'wordpress-theme'),
    //     'icon'  => 'statistics',
    // ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'item-list-with-images',
        'title' => __('Item List', 'wordpress-theme'),
        'icon'  => 'item-list-with-images',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'testimonials',
        'title' => __('Testimonials', 'wordpress-theme'),
        'icon'  => 'testimonials',
    ]);

    // wordpress-theme_register_acf_block([
    //     'slug'  => 'text-with-content-alt',
    //     'title' => __('Text with Content (Alt)', 'wordpress-theme'),
    //     'icon'  => 'text-with-content-alt',
    // ]);

    // wordpress-theme_register_acf_block([
    //     'slug'  => 'multiple-images',
    //     'title' => __('Text with Multiple Images', 'wordpress-theme'),
    //     'icon'  => 'multiple-images',
    // ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'text-columns',
        'title' => __('Text Columns', 'wordpress-theme'),
        'icon'  => 'text-columns',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'logo-slider',
        'title' => __('Logo Slider', 'wordpress-theme'),
        'icon'  => 'logo-slider',
    ]);

    // wordpress-theme_register_acf_block([
    //     'slug'  => 'link-list',
    //     'title' => __('Link List', 'wordpress-theme'),
    //     'icon'  => 'link-list',
    // ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'latest-news',
        'title' => __('Latest News', 'wordpress-theme'),
        'icon'  => 'latest-news',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'team-members',
        'title' => __('Team Members', 'wordpress-theme'),
        'icon'  => 'team-members',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'accordion',
        'title' => __('Accordion', 'wordpress-theme'),
        'icon'  => 'accordion',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'image-columns',
        'title' => __('Image Columns', 'wordpress-theme'),
        'icon'  => 'image-columns',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'icon-list',
        'title' => __('Icon List', 'wordpress-theme'),
        'icon'  => 'icon-list',
    ]);

    wordpress-theme_register_acf_block([
        'slug'  => 'gallery',
        'title' => __('Gallery', 'wordpress-theme'),
        'icon'  => 'gallery',
    ]);
});