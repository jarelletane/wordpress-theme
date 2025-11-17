<?php
$block        = get_block_start('accordion');
echo $block['html'];
$number       = $block['number'];
$h_tag        = $block['h-tag'];
$h_style      = $block['h-style'] ?? 'h2';
$button_style = 'btn ' . ($block['button-style'] ?? '');

$heading = get_field('heading');
$text = get_field('text');
$button_main = get_field('button');
$text_with_button = get_field('text_with_button');

if($heading || $text): ?>
<div class="container mx-auto">
    <div class="mb-10">
        <div>
            <?php if ($heading): ?>
            <<?= $h_tag; ?> class="<?= $h_style; ?>style mb-5"><?= $heading; ?></<?= $h_tag; ?>>
            <?php endif; ?>
            <?= $text ? '<div>'.$text.'</div>' : null; ?>
        </div>
    </div>
</div>
<?php
endif;

if (have_rows('items')) : ?>
<div class="container mx-auto c-accordion" id="accordion-<?php echo esc_attr($number); ?>" data-accordion>
    <?php
        $i = 0;
        while (have_rows('items')) :
            the_row();
            $i++;

            $title   = get_sub_field('title');
            $content = get_sub_field('content');
            $image   = get_sub_field('image');
            $button  = get_sub_field('button');

            $heading_id = "acc-{$number}-hdr-{$i}";
            $panel_id   = "acc-{$number}-panel-{$i}";
            ?>

    <section class="c-accordion__item border-t-2 border-black">
        <<?= esc_html($h_tag); ?>
            class="c-accordion__title <?= esc_attr($h_style); ?> flex items-center justify-between"
            id="<?php echo esc_attr($heading_id); ?>">

            <div class="c-accordion__button" aria-expanded="false" aria-controls="<?php echo esc_attr($panel_id); ?>"
                data-acc-button>
                <h3 class="c-accordion__label text-brand">
                    <?php echo esc_html($title); ?>
                </h3>
            </div>

            <div class="plus-minus-icon">
                <span></span><span></span>
            </div>
        </<?= esc_html($h_tag); ?>>

        <div id="<?php echo esc_attr($panel_id); ?>" class="c-accordion__panel" role="region"
            aria-labelledby="<?php echo esc_attr($heading_id); ?>" hidden data-acc-panel>
            <div class="c-accordion__panel-inner pb-10">
                <div class="grid gap-14 grid-cols-1 xl:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))]">
                    <div>
                        <?php
                    if ($content) {
                        echo apply_filters('the_content', $content);
                    }

                    if ($button && isset($button['url'])) {
                        printf(
                            '<a href="%s" class="%s" target="%s">%s</a>',
                            esc_url($button['url']),
                            esc_attr($button_style),
                            esc_attr($button['target'] ?: '_self'),
                            esc_html($button['title'])
                        );
                    } ?>
                    </div>

                    <?php
                        if ($image) {
                            echo '<div class="mt-4 xl:mt-0">'.wp_get_attachment_image($image['ID'], 'full', false, ['class' => 'mb-4']).'</div>';
                        }
                        ?>
                </div>
            </div>
        </div>
    </section>

    <?php endwhile; ?>
</div>
<?php endif;

if($button_main): ?>
<div class="container mx-auto mt-10">
    <div class="text-center xl:text-left xl:max-w-70/100 mx-auto flex flex-col xl:flex-row items-center justify-center">
        <?= $button_main ? '<div class="mb-5 xl:mb-0 lg:me-10 whitespace-nowrap">'.get_button($button_main, $button_style.' large').'</div>' : null; ?>
        <?php echo $text_with_button ? '<p>'.$text_with_button.'</p>' : null; ?>
    </div>
</div>
<?php endif;

echo get_block_end();
?>