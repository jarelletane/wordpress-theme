<?php
$block   = get_block_start('icon-list');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'];
$button_style =  'btn large '.$block['button-style'];

$heading = get_field('heading');
$text = get_field('text');
$icons = get_field('icons');
?>

<?php if (is_array($icons) || $heading || $text): ?>
<div class="icons-container">
    <?php if($heading || $text) { ?>
    <div class="container mx-auto text-center lg:text-start">
        <?php 
        echo $heading ? '<'.$h_tag.' class="'.$h_style.'style text-secondary">'.$heading.'</'.$h_tag.'>' : null;
        echo $text ? '<div class="mt-5 lg:w-60/100">'.$text.'</div>' : null; ?>
    </div>
    <?php } 
    if(is_array($icons)): ?>
    <div
        class="container grid gap-0 grid-cols-1 lg:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))] mt-10 lg:mt-20">
        <?php 
        $count = 1;
        foreach($icons as $icon) {
            $image = $icon['image'] ?? null;
            $title = $icon['title'] ?? null; ?>
        <div class="icon-item text-center flex items-center py-5 lg:py-0 justify-center lg:justify-start">
            <?php 
            echo $image ? get_custom_image($image, 'w-[73px] h-[73px] mr-15') : null;
            echo $title ? '<h3>'.$title.'</h3>' : null; ?>
        </div>
        <?php
        $count++; } ?>
    </div>
    <?php endif; ?>
</div>
<?php endif;

echo get_block_end(); ?>