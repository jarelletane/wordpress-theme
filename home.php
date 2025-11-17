<?php
get_header();

// get page banner template here
get_template_part('template-parts/banner-page');

$posts_page_id = (int) get_option('page_for_posts');

    if (have_posts()) : ?>
<div class="container mx-auto py-20">
    <div class="grid grid-cols-1 gap-10">
        <?php
      while (have_posts()) : the_post();
        get_template_part(
          'template-parts/article-two',
          'card',
          [
            'post_id'   => get_the_ID(),
            'btn_class' => 'btn btn-black btn-outline',   // or 'btn btn-accent btn-outline'
            'btn_label' => 'Read more',
          ]
        );
      endwhile;
      wp_reset_postdata(); ?>
    </div>
    <hr class="bg-black mt-10 h-[2px]">
    <nav class="mt-10 flex items-center justify-center"
        aria-label="<?php esc_attr_e('Posts navigation', 'wordpress-theme-theme'); ?>">
        <?php
        the_posts_pagination([
          'mid_size'           => 1,
          'prev_text'          => '<span class="btn btn-black btn-outline">'. esc_html__( 'Newer', 'wordpress-theme-theme' ) .'</span>',
          'next_text'          => '<span class="btn btn-black btn-outline">'. esc_html__( 'Older', 'wordpress-theme-theme' ) .'</span>',
          'screen_reader_text' => __( 'Posts navigation', 'wordpress-theme-theme' ),
          'before_page_number' => '<span class="sr-only">'. __( 'Page', 'wordpress-theme-theme' ) .' </span>',
        ]);
        ?>
    </nav>
</div>
<?php
    endif;

    if ( $posts_page_id ) {
        // Get raw content from the Posts page
        $content = get_post_field('post_content', $posts_page_id);
    
        // Apply shortcodes and the_content filters (embeds, wpautop, etc.)
        echo apply_filters('the_content', $content);
    }

get_footer(); 