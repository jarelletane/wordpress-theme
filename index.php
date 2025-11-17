<?php get_header(); ?>
<div class="container mx-auto px-4 py-8">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('mb-10'); ?>>
      <h2 class="text-2xl font-semibold mb-2"><a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <div class="prose max-w-none"><?php the_excerpt(); ?></div>
    </article>
  <?php endwhile; the_posts_navigation(); else: ?>
    <p><?php _e('No posts found', 'wordpress-theme'); ?></p>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
