<?php
/**
 * Template Name: Container Page
 * Description: Page template with content inside .container.mx-auto
 */

get_header();

// Optional banner partial (adjust to your path)
get_template_part('template-parts/banner-page');
?>

<div class="container mx-auto py-10">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="entry-content">
            <?php the_content();
          // Support for paginated content
          wp_link_pages([
            'before' => '<div class="page-links">',
            'after'  => '</div>',
          ]);
          ?>
        </div>
    </article>
    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>