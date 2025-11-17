<?php
$block   = get_block_start('timeline');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$button_style =  'btn btn-on-white '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$years   = get_field('years');

if ($heading || !empty($years)): ?>
<div class="timeline">
    <div class="container mx-auto">
        <?php if ($heading): ?>
        <div class="text-center">
            <<?= $h_tag; ?> class="h2style mb-4 w-border center text-brand">
                <?= $heading; ?>
            </<?= $h_tag; ?>>
        </div>
        <?php endif; ?>

        <?php if (!empty($years)): 
            $uid = 'timeline-' . (($block['number'] ?? null) ?: wp_unique_id());
            $year_labels = [];
            foreach ($years as $it) { $year_labels[] = (string)($it['year'] ?? ''); }
            $year_labels_json = wp_json_encode($year_labels);
            ?>
        <div id="<?php echo esc_attr($uid); ?>" class="timeline-block"
            data-years='<?php echo esc_attr($year_labels_json); ?>'>

            <!-- Years pagination bar (filled by Swiper renderBullet) -->
            <div
                class="timeline-years swiper-pagination mb-6 overflow-x-auto whitespace-nowrap pb-2 border-b border-gray-200">
            </div>

            <div class="timeline-swiper swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($years as $item): 
                        $year  = $item['year']  ?? '';
                        $title = $item['title'] ?? '';
                        $text  = $item['text']  ?? '';
                        $image = $item['image'] ?? null;
                    ?>
                    <div class="swiper-slide">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                            <!-- Left column -->
                            <div>
                                <?php if ($year): ?>
                                <div class="text-brand font-semibold tracking-wide mb-2"><?php echo esc_html($year); ?>
                                </div>
                                <?php endif; ?>
                                <?php if ($title): ?>
                                <h3 class="text-2xl font-semibold mb-3"><?php echo esc_html($title); ?></h3>
                                <?php endif; ?>
                                <?php if ($text): ?>
                                <div class="prose max-w-none"><?php echo wp_kses_post($text); ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Right column (image) -->
                            <div class="relative">
                                <?php echo $image ? get_custom_image($image, 'object-cover rounded-xl w-full h-auto') : ''; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php endif;

echo get_block_end();