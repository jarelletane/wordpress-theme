<?php
get_header();

// get page banner template here
get_template_part('template-parts/banner-page');

while (have_posts()) : the_post();
  the_content();
endwhile;

get_footer(); 