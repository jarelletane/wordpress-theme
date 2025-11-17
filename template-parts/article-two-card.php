<?php
$post_id   = $args['post_id'] ?? get_the_ID();
$btn_class = $args['btn_class'] ?? 'btn btn-accent';
$btn_label = $args['btn_label'] ?? __('Read more', 'your-textdomain');

$title_raw   = get_the_title($post_id);
$title_plain = html_entity_decode($title_raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$title_cased = ifx_title_case($title_plain, [
  'ShapeCUT'=>'ShapeCUT','WordPress'=>'WordPress','WooCommerce'=>'WooCommerce'
]);
$perma   = get_permalink($post_id);
$thumb   = get_the_post_thumbnail_url($post_id, 'large');
$excerpt = has_excerpt($post_id) ? get_the_excerpt($post_id) : wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $post_id)), 24);
$cats = get_the_category();
?>
<article class="news-item !no-underline" data-aos="fade-up" data-aos-delay="100">
    <hr class="bg-black h-[2px] mb-10">
    <div class="grid grid-cols-1 lg:grid-cols-[7fr_5fr] gap-10 xl:gap-20">
        <div>
            <div>
                <?php
                if ( $cats ) {
                    $names = array_map( fn($c) => esc_html( $c->name ), $cats );
                    echo '<h4 class="uppercase">'.implode(', ', $names).'</h4>';
                } ?>
                <h3 class="h3style text-black font-bold leading-snug mb-2 no-underline normal-case">
                    <a href="<?= esc_url($perma); ?>"
                        class="!no-underline hover:underline"><?= esc_html($title_cased); ?></a>
                </h3>

                <?php if (!empty($excerpt)) : ?>
                <p class="text-black mb-4"><?= esc_html($excerpt); ?></p>
                <?php endif; ?>
            </div>

            <div class="mt-5">
                <a href="<?= esc_url($perma); ?>" class="<?= esc_attr($btn_class); ?>">
                    <?= esc_html($btn_label); ?>
                </a>
            </div>
        </div>
        <?php if ($thumb) : ?>
        <a href="<?= esc_url($perma); ?>" class="block !no-underline bg-brand">
            <?php echo $thumb ? get_custom_image($thumb, 'w-full object-cover max-w-full aspect-680/453') : ''; ?>
        </a>
        <?php endif; ?>
    </div>
</article>