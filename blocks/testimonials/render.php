<?php
$block = get_block_start('testimonials');
echo $block['html'];

$number        = $block['number']; // unique per block instance
$h_tag         = $block['h-tag'] ?? 'h2';
$h_style       = $block['h-style'] ?? 'h2';
$button_style  = 'btn btn-on-white ' . ($block['button-style'] ?? '');

// ACF fields
$heading = get_field('tc_heading');
$shortcode = get_field('shortcode'); 

// Query Testimonials CPT
$q = new WP_Query([
    'post_type'      => 'testimonials',
    'posts_per_page' => -1,
    'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
    'post_status'    => 'publish',
]);
?>

<div class="container mx-auto py-10">
    <?php if ($heading): ?>
    <<?= esc_html($h_tag); ?> class="<?= esc_attr($h_style); ?>style text-white">
        <?= esc_html($heading); ?>
    </<?= esc_html($h_tag); ?>>
    <?php endif; ?>

    <?php if($shortcode):
    echo '<div class="mt-5">'.do_shortcode($shortcode).'</div>';
    elseif ($q->have_posts()): ?>
    <div class="testimonials-swiper swiper mt-10">
        <div class="swiper-wrapper">
            <?php while ($q->have_posts()): $q->the_post(); ?>
            <div class="swiper-slide">
                <blockquote class="bg-white rounded-lg p-10">
                    <p class="mb-4"><?php echo wp_kses_post(apply_filters('the_content', get_the_content())); ?></p>
                    <?php if (get_the_title()) : ?>
                    <footer class="text-sm font-semibold text-gray-800">— <?php the_title(); ?></footer>
                    <?php endif; ?>
                </blockquote>
            </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="swiper-pagination mt-6"></div>
    </div>
    <?php endif; ?>
</div>

<?php echo get_block_end(); ?>