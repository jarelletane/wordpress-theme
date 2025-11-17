<?php
$block   = get_block_start('image-columns');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'];
$button_style = 'btn '.$block['button-style'];

$heading = get_field('heading');
$text = get_field('text');
$image_columns = get_field('image_columns');
?>

<div class="container mx-auto cloud-left" x-data="{ active: null }" x-cloak>
    <?php if ($heading || $text): ?>
    <div class="text-center mb-10">
        <?php
                echo $heading ? '<'.$h_tag.' class="'.$h_style.'style">'.$heading.'</'.$h_tag.'>' : null;
                echo $text ? '<div class="lg:w-70/100 mx-auto mt-10">'.$text.'</div>' : null; 
            ?>
    </div>
    <?php endif; ?>

    <?php if (is_array($image_columns)): ?>
    <?php $total = count($image_columns); ?>

    <!-- ROW WRAPPER (lock height + prevent scroll) -->
    <div class="flex flex-wrap lg:flex-nowrap transition-all duration-500 ease-in-out overflow-hidden relative"
        style="align-items:stretch;">
        <?php 
            foreach($image_columns as $i => $col) { 
                $image = $col['image'] ?? null;
                $text = $col['text'] ?? null;
                $side_text = $col['side_text'] ?? null;
                $side_button = $col['side_column'] ?? null;

                $truncated = $side_text;

                // Truncate side text safely
                // $limit = 80;
                // $clean_text = wp_strip_all_tags($side_text);
                // $truncated = mb_strlen($clean_text) > $limit
                //     ? mb_substr($clean_text, 0, $limit) . '…'
                //     : $clean_text;
            ?>
        <!-- COLUMN -->
        <div class="group relative flex flex-col lg:flex-row items-start text-center cursor-pointer
                       lg:border-r-2 lg:border-brand
                       transition-[flex,margin,padding,width] duration-700 ease-in-out" :class="active === <?= $i ?> 
                    ? 'lg:flex-[1] lg:basis-1/2' 
                    : 'lg:flex-[1] lg:basis-1/4'" @click="active = active === <?= $i ?> ? null : <?= $i ?>"
            style="align-self:stretch;">
            <!-- LEFT: Image + Text -->
            <div class="flex flex-col items-center justify-start w-full transition-[padding,width] duration-700 ease-in-out
                           py-3 lg:py-4 h-auto" :class="active === <?= $i ?> ? 'lg:w-1/2 px-5' : 'lg:w-full px-2'">
                <?php 
                    echo $image 
                        ? '<div class="transition-transform duration-700 ease-in-out mb-2"
                                :class=\"active === '.$i.' ? \'scale-105\' : \'scale-100\'\">'
                            .get_custom_image($image, 'aspect-square rounded-full w-2/3 lg:w-60/100 mx-auto')
                          .'</div>' 
                        : null;

                    echo $text ? '<h4 class="text-base lg:text-lg leading-snug mb-0 !font-normal">'.esc_html($text).'</h4>' : null; 
                    ?>
            </div>

            <!-- RIGHT: Structural Side Panel -->
            <div class="hidden lg:flex relative flex-col justify-start text-left
                           transition-[padding,width] duration-500 ease-in-out" :class="active === <?= $i ?> 
                        ? 'lg:w-1/2 px-6 py-3' 
                        : 'lg:w-0 px-0 py-0'" style="min-height: 100%;">
                <!-- ACTUAL PANEL OVERLAY (same height for all, fade only) -->
                <div class="absolute inset-0 flex flex-col justify-start px-6 py-3 transition-opacity duration-500 ease-in-out"
                    :class="active === <?= $i ?> 
                        ? 'opacity-100 pointer-events-auto delay-[600ms]' 
                        : 'opacity-0 pointer-events-none delay-[0ms]'" style="min-height: 100%; overflow-y:visible;">
                    <?php if ($side_text): ?>
                    <div class="mb-3 leading-relaxed">
                        <p><?= esc_html($truncated) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if ($side_button): ?>
                    <div class="mt-auto pt-2">
                        <a href="<?= esc_url($side_button['url'] ?? '#') ?>" class="<?= esc_attr($button_style) ?>">
                            <?= esc_html($side_button['title'] ?? 'Learn More') ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- MOBILE PANEL -->
            <div class="lg:hidden w-full transition-all duration-500 ease-in-out text-center" :class="active === <?= $i ?> 
                        ? 'opacity-100 translate-y-0 max-h-[600px] mt-2 px-4' 
                        : 'opacity-0 -translate-y-2 max-h-0 overflow-hidden mt-0 px-4'">
                <?php if ($side_text): ?>
                <div class="mb-2"><?= $side_text ?></div>
                <?php endif; ?>
                <?php if ($side_button): ?>
                <a href="<?= esc_url($side_button['url'] ?? '#') ?>" class="<?= esc_attr($button_style) ?>">
                    <?= esc_html($side_button['title'] ?? 'Learn More') ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php endif; ?>
</div>

<?php echo get_block_end(); ?>