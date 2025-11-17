<?php
$block   = get_block_start('item-list');
echo $block['html'];
$number  = $block['number'];
$h_tag   = $block['h-tag'] ?: 'h2';
$h_style   = $block['h-style'] ?: 'h2';
$button_style = 'btn large '.$block['button-style'];

$heading  = get_field('heading');
$text   = get_field('text');
$list   = get_field('list');
$button_text    = get_field('button_text');
$button   = get_field('button');

$has_content = $heading || $button;
?>

<?php if ($has_content): ?>
<div class="item-list-container py-16 lg:py-30">

    <div class="container">
        <div>
            <?php if ($heading): ?>
            <div>
                <<?= tag_escape($h_tag) ?> class="<?= $h_style ?>style text-brand mb-7">
                    <?= esc_html($heading) ?>
                </<?= tag_escape($h_tag) ?>>
            </div>
            <?php endif; 

            echo $text ? '<div>'.$text.'</div>' : null; 
            
            if (!empty($list)) : ?>
            <div class="mt-15">
                <?php foreach ($list as $it): 
                $title = $it['title'] ?? null;
                $content = $it['content'] ?? null; ?>
                <div
                    class="grid grid-cols-1 lg:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))] py-5 border-b-1 border-brand">
                    <?php 
                echo $title ? '<h3 class="text-brand">'.$title.'</h3>' : null;
                echo $content ? '<div>'.$content.'</div>' : null; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif;
            
            if ($button || $button_text): ?>
            <div class="mt-15 text-center mx-auto lg:w-70/100 flex flex-col lg:flex-row items-center justify-center">
                <?php echo $button_text ? '<p>'.$button_text .'</p>' : null; ?>
                <?php echo $button ? '<div class="whitespace-nowrap lg:ml-15 mb-5">'.get_button($button, $button_style).'</div>' : null; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php echo get_block_end(); ?>