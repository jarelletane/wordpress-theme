<?php
$block   = get_block_start('latest-news');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'] ?? 'h2';
$button_style =  'btn '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$text   = get_field('text');

$q = new WP_Query([
    'posts_per_page'      => 4,
    'ignore_sticky_posts' => 1,
    'post_status'         => 'publish',
]);

if ($heading): ?>
<div class="latest-news container mx-auto">
    <div class="mx-auto w-full" data-aos="fade-right" data-aos-delay="200">
        <div>
            <?php if ($heading): ?>
            <<?= $h_tag; ?> class="<?php echo $h_style; ?>style mb-0 text-brand">
                <?= $heading; ?>
            </<?= $h_tag; ?>>
            <?php endif; 
            echo $text ? '<div class="mt-5">'.$text.'</div>' : null; ?>
        </div>
    </div>
</div>

<?php
    if ($q->have_posts()) : ?>
<div class="container mx-auto">
    <div class="grid grid-cols-1 lg:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))] gap-6 mt-8">
        <?php
      while ($q->have_posts()) : $q->the_post();
        get_template_part(
          'template-parts/article',
          'card',
          [
            'post_id'   => get_the_ID(),
            'btn_class' => $button_style,   // or 'btn btn-accent btn-outline'
            'btn_label' => 'Read more',
          ]
        );
      endwhile;
      wp_reset_postdata(); ?>
    </div>
</div>
<?php
    endif; ?>

<?php endif;

echo get_block_end();