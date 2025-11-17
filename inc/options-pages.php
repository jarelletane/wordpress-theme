<?php

add_action('acf/init', function () {
  acf_add_options_page(array(
    'page_title' => 'Business Details',
    'menu_title' => 'Business Details',
    'menu_slug'  => 'business-details',
    'capability' => 'manage_options',
    'redirect'   => false,
    'icon_url'   => 'dashicons-paperclip',   // paperclip icon
  ));
  
  acf_add_options_page(array(
    'page_title' => 'Theme Settings',
    'menu_title' => 'Theme Settings',
    'menu_slug'  => 'theme-settings',
    'capability' => 'manage_options',
    'redirect'   => false,
    'icon_url'   => 'dashicons-desktop',     // computer screen icon
  ));
  
});