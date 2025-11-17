<?php
// 1) Preconnect so fonts start faster
add_action('wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
  }, 1);
  
  // 2) Enqueue the stylesheet with repeated family params
  add_action('wp_enqueue_scripts', function () {
    $families = [
      // Use + for spaces; request only what you need to keep payload small
      'Fira+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900',
      'Open+Sans:ital,wght@0,300..800;1,300..800'
    ];
  
    $href = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', $families) . '&display=swap';
    wp_enqueue_style('wordpress-theme-fonts', $href, [], null);
  });
  