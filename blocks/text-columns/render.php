<?php
$block   = get_block_start('text-columns');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'] ?? 'h2';
$button_style =  'btn '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$text   = get_field('text');
$column   = get_field('column');

if ($heading || $column): ?>
<div class="text-columns container mx-auto">
    <div data-aos="fade-right" data-aos-delay="200">
        <div class="mb-10">
            <?php if ($heading): ?>
            <<?= $h_tag; ?> class="<?= $h_style; ?>style mb-0 text-brand">
                <?= $heading; ?>
            </<?= $h_tag; ?>>
            <?php endif;
            echo $text ? $text : null; ?>
        </div>
    </div>
    <?php if(!empty($column)): ?>
    <div class="grid gap-14 grid-cols-1 sm:grid-cols-2 lg:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))]">
        <?php 
        $count = 1;
        foreach($column as $item) {
            $image =  $item['image'] ?? null;
            $title =  $item['title'] ?? null;
            $text =  $item['text'] ?? null;
            $button =  $item['button'] ?? null;
            ?>
        <div class="column-item" data-aos="fade-up" data-aos-delay="<?php echo $count; ?>00">
            <?php 
                echo $image ? '<div class="mb-5">'.get_custom_image($image, 'aspect-[4/3] w-full').'</div>' : null; 
                echo $title ? '<div class="heading text-brand"><h3>'.$title.'</h3></div>' : null;
                echo $text ? '<div>'.$text.'</div>' : null;
                echo $button ? get_button($button, $button_style) : null; ?>
        </div>

        <?php $count++; } ?>
    </div>
    <?php endif; ?>
</div>
<?php endif;

echo get_block_end();