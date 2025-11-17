<?php
$block   = get_block_start('cta');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'];
$button_style =  'btn large '.$block['button-style'];

$ctas = get_field('ctas');
$colors = array("secondary", "brand");
?>

<?php if (is_array($ctas)): ?>
<div class="cta-container">
    <div class="container grid gap-0 grid-cols-1 lg:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))]">
        <?php 
        $count = 1;
        foreach($ctas as $cta) {
            $heading = $cta['heading'] ?? null;
            $text = $cta['text'] ?? null;
            $button = $cta['button'] ?? null;
            $background = $count % 2 === 1 ? 'bg-secondary' : 'bg-brand'; ?>
        <div class="cta-item text-center <?= $background ?> p-10">
            <div class="lg:w-70/100 mx-auto">
                <?php 
                echo $heading ? '<'.$h_tag.' class="'.$h_style.'style">'.$heading.'</'.$h_tag.'>' : null;
                echo $text;
                echo $button ? '<div class="mt-5">'.get_button($button, $button_style).'</div>' : null; ?>
            </div>
        </div>
        <?php
        $count++; } ?>
    </div>
</div>
<?php endif;

echo get_block_end(); ?>