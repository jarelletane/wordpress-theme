<?php
$block   = get_block_start('item-list');
echo $block['html'];
$number  = $block['number'];
$h_tag   = $block['h-tag'] ?: 'h2';
$button_style = 'btn btn-on-white '.$block['button-style'] ?: 'btn btn-on-white btn-accent btn-solid';

$heading  = get_field('heading');
$subheading   = get_field('subheading');
$text   = get_field('text');
$items    = get_field('items');

$has_content = $heading || $button;
?>

<?php if ($has_content): ?>
<div class="item-list-container container">
    <div>
        <?php if ($heading): ?>
        <<?= tag_escape($h_tag) ?> class="h2style">
            <?= esc_html($heading) ?>
        </<?= tag_escape($h_tag) ?>>
        <?php endif; 

        echo $subheading ? '<h3 class="text-accent">'.$subheading.'</h3>' : null;

        echo $text ? '<div class="w-full lg:w-11/12 pt-5">'.$text.'</div>' : null; ?>

        <?php if (!empty($items)) : ?>
        <div class="mt-10">
            <?php 
            $count = 1;
            foreach ($items as $it) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-[5fr_7fr] border-b-1 border-brand py-5" data-aos="fade-up"
                data-aos-delay="<?php echo $count; ?>00">
                <h3>
                    <?php echo esc_html($it['title']); ?>
                </h3>
                <?php echo $it['text'] ? '<p>'.$it['text'].'</p>' : null; ?>
            </div>
            <?php $count++; endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>

<?php echo get_block_end(); ?>