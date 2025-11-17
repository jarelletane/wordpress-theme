<?php
$post_id   = $args['post_id'] ?? get_the_ID();
$btn_class = $args['btn_class'] ?? 'btn btn-accent';
$btn_label = $args['btn_label'] ?? __('Read more', 'your-textdomain');

$title_raw   = get_the_title($post_id);
$title_plain = html_entity_decode($title_raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$title_cased = ifx_title_case($title_plain, [
  'ShapeCUT'=>'ShapeCUT','WordPress'=>'WordPress','WooCommerce'=>'WooCommerce'
]);
$perma   = get_field('linkedin', $post_id);
$title   = get_field('title', $post_id);
$custom_logo_id = get_theme_mod('custom_logo');
$logo = wp_get_attachment_image_src($custom_logo_id, 'full');
$thumb   = get_the_post_thumbnail_url($post_id, 'large');
$excerpt = has_excerpt($post_id) ? get_the_excerpt($post_id) : wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $post_id)), 24);
?>
<article class="news-item py-6 flex flex-col !no-underline" data-aos="fade-up" data-aos-delay="100">
    <?php if ($thumb || $logo) : ?>
    <a href="<?= esc_url($perma); ?>"
        class="!no-underline bg-secondary aspect-[464/603] flex items-center justify-center">
        <?php echo $thumb ? get_custom_image($thumb, 'w-full object-cover max-w-full aspect-[464/603]') : ($logo[0] ? '<img width="150" height="100" src="'.$logo[0].'">' : null); ?>
    </a>
    <?php endif; ?>

    <div class="pt-6 flex flex-col justify-between flex-grow">
        <div>
            <h3 class="h3style font-bold leading-snug mb-2 no-underline">
                <a href="<?= esc_url($perma); ?>"
                    class="!no-underline hover:underline"><?= esc_html($title_cased); ?></a>
            </h3>

            <?php if (!empty($title)) : ?>
            <p class="mb-4"><?= esc_html($title); ?></p>
            <?php endif; ?>
        </div>

        <?php if($perma): ?>
        <div class="mt-5">
            <a target="_blank" href="<?= esc_url($perma); ?>" class="<?= esc_attr($btn_class); ?>">
                <?= esc_html($btn_label); ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</article>