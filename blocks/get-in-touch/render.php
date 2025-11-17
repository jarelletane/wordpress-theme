<?php
$block   = get_block_start('get-in-touch');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$button_style =  'btn btn-on-white btn-accent btn-solid';

$get_in_touch = get_field('get_in_touch');

// Ensure array and trim strings
$get_in_touch = is_array($get_in_touch) ? array_map(
    fn($v) => is_string($v) ? trim($v) : $v,
    $get_in_touch
) : [];

// Pull bits
$heading = $get_in_touch['heading'] ?? '';
$text    = $get_in_touch['text'] ?? '';
$form    = $get_in_touch['form'] ?? '';
$background_image    = $get_in_touch['background_image'] ?? '';

$map = get_field('map', 'option');
$opening_hours = get_field('opening_hours', 'option');
$address = get_field('address', 'option');
$address_url = get_field('address_link', 'option');

$phone = get_field('phone', 'option');
$facsimile = get_field('facsimile', 'option');
$phone_alt = get_field('phone_alt', 'option');
$email = get_field('email', 'option');

// Is there anything to show?
$has_git = ($heading !== '' || $text !== '');
?>

<?php if ($has_git): ?>
<div class="git-container"
    <?php echo $background_image ? 'style="background-image:url('.$background_image['url'].');"' : null; ?>>
    <div class="container">
        <div class="grid grid-cols-1 gap-y-6 lg:grid-cols-2 lg:gap-x-30">
            <div>
                <?php 
                echo $heading ? '<'.$h_tag.' class="h2style">'.$heading.'</'.$h_tag.'>' : null;
                if ($text !== ''): ?>
                <div class="mt-5"><?= wp_kses_post(wpautop($text)) ?></div>
                <?php endif; ?>
            </div>
            <?php 
            echo $form ? '<div>'.$form.'</div>' : null; ?>
        </div>
    </div>
</div>
<?php endif;

echo get_block_end(); ?>