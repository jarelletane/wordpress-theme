<?php
$block   = get_block_start('banner');
echo $block['html'];
$number  = $block['number'];
$h_tag   = $block['h-tag'] ?: 'h2';
$h_style  =  $block['h-style'] ?? 'h1';
$button_style =  'btn large '.$block['button-style'];

$subtitle = get_field('subtitle');
$heading  = get_field('heading');
$text  = get_field('text');
$button   = get_field('button');
$bg_img   = get_field('background_image');
$video    = get_field('video');
$text_position    = get_field('text_position');
$center = $text_position === 'Center';
$right = $text_position === 'Right';

$bg_style = $bg_img ? 'bg-no-repeat bg-cover before:content-[] before:bg-brand before:w-full before:h-full before:absolute before:left-0 before:top-0 before:opacity-48 mix-blend-multiply' : 'bg-gradient-hero';

$video_url  = $video['youtube_url'] ?? null;
$video_file = $video['file'] ?? null;

$has_content = $subtitle || $heading || $button || $bg_img;
?>

<?php if ($has_content): ?>
<div class="banner-container relative overflow-hidden bg-brand flex flex-col items-center justify-center <?php echo $bg_style; echo $bg_img ? ' background' : '' ?> min-h-[420px] lg:min-h-[636px] py-16 lg:py-30"
    <?php echo $bg_img ? 'style="background-image:url('.esc_url($bg_img['url']).');"' : '' ?>>

    <!-- Background video layer (below content) -->
    <?php if ($video_url): ?>
    <div class="ytbg absolute inset-0 z-0" data-yt-url="<?= esc_url($video_url) ?>" data-yt-start="0" data-yt-end="0"
        data-yt-zoom="1.06">
    </div>
    <?php elseif ($video_file): ?>
    <div class="ytbg absolute inset-0 -z-10">
        <video class="ytbg__media" autoplay muted loop playsinline>
            <source src="<?= esc_url($video_file) ?>" type="video/mp4">
        </video>
    </div>
    <?php endif;
    
    $con_1 = $right ? ' xl:justify-items-end' : ($center ? ' justify-items-center text-center' : null);
    $con_2 = $right || $center ?  'xl:w-10/12' : 'xl:w-9/12'; ?>

    <!-- Foreground content -->
    <div class="container relative z-10">
        <div class="grid grid-cols-1 <?php echo $con_1; ?>">
            <div class="<?php echo $con_2; ?>" data-aos="fade-right" data-aos-delay="200">
                <?php if ($heading): ?>
                <<?= tag_escape($h_tag) ?> class="<?php echo $h_style; ?>style text-white mb-4">
                    <?= esc_html($heading) ?>
                </<?= tag_escape($h_tag) ?>>
                <?php endif; ?>
                <?php if ($subtitle): ?>
                <h2 class="h2style"><?= esc_html($subtitle) ?></h2>
                <?php endif; 
                echo $text ? '<div class="text-white py-5">'.$text.'</div>' : null;
                if ($button): ?>
                <div class="mt-8"><?= get_button($button, $button_style) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php echo get_block_end(); ?>