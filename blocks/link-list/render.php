<?php
$block   = get_block_start('link-list');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'] ?? 'h2';
$button_style =  'btn '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$images   = get_field('images');
$links   = get_field('links');

if ($heading || $images): ?>
<div class="link-list container mx-auto">
    <div class="mx-auto w-full mb-20" data-aos="fade-right" data-aos-delay="200">
        <div>
            <?php if ($heading): ?>
            <<?= $h_tag; ?> class="<?php echo $h_style; ?>style mb-0">
                <?= $heading; ?>
            </<?= $h_tag; ?>>
            <?php endif; ?>
        </div>
    </div>
    <?php 
    // Image list
    if(!empty($images)): ?>
    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[repeat(auto-fit,_minmax(0,_1fr))] image-list">
        <?php 
        $count = 1;
        foreach($images as $item) {
            $image = $item['image'] ?? null;
            $title = $item['title'] ?? null;
            ?>
        <div class="image-item" data-aos="fade-up" data-aos-delay="<?php echo $count; ?>00">
            <?php echo $image ? '<div class="mb-5">'.get_custom_image($image).'</div>' : null; ?>
            <?php echo $title ? '<h4>'.$title.'</h4>' : null; ?>
        </div>
        <?php $count++; } ?>
    </div>
    <?php endif;
    // Link list
    if(!empty($links)): ?>
    <div class="mt-10">
        <?php 
            $count = 1;
            foreach($links as $item) {
                $link = $item['link'] ?? null;
                $link_url = $link['url'] ?? null;
                $link_title = $link['title'] ?? null;
                $link_target = $link['target'] ? $link['target'] : '_self';
                ?>
        <div class="link-list border-b-2 border-black" data-aos="fade-up" data-aos-delay="<?php echo $count; ?>00">
            <div class="link-item items-center py-8 grid gap-10 lg:grid-cols-2">
                <?php 
                echo $link ? '<h3>'.esc_html( $link_title ).'</h3>' : null; 
                echo $link ? '<div class="flex lg:justify-end"><a class="'.$button_style.'" href="'.esc_url( $link_url ).'" target="'.esc_attr( $link_target ).'">Learn More</a></div>' : null; ?>
            </div>
        </div>
        <?php $count++; } ?>
    </div>
    <?php endif;?>


</div>
<?php endif;

echo get_block_end();