<?php
get_header();

// get page banner template here
get_template_part('template-parts/banner-page');

$posts_page_id = (int) get_option('page_for_posts');
$cats = get_the_category();
$postDate = get_the_date('F j, Y');

    if (have_posts()) : ?>
<div class="container mx-auto py-20">
    <div class="grid grid-cols-1 gap-10">
        <?php
      while (have_posts()) : the_post();
        if ( $cats ) {
            $names = array_map( fn($c) => esc_html( $c->name ), $cats );
            echo '<h4><span class="uppercase">'.implode(', ', $names).'</span> - '.$postDate.'</h4>';
        } 
        echo '<hr class="bg-black h-[2px] mb-10">';
        echo '<div class="mx-auto lg:max-w-90/100">';
        the_content(); ?>
        <div class="aspect-[16/9] mt-10">
            <?php echo get_the_post_thumbnail(
                get_the_ID(),
                'full',
                ['class' => 'w-full h-full object-cover']
            ); ?>
        </div>
        <?php
        echo '</div>';
      endwhile;
      wp_reset_postdata(); ?>
    </div>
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