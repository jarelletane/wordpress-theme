<?php
// Use the Posts page ID on the blog index; otherwise use current page ID
$page_id = is_home() ? (int) get_option('page_for_posts') : get_the_ID();

$show_title  = ! is_front_page(); // keep your logic
$banner_text = get_field('banner_text', $page_id); // pull ACF from the right page

if ( $show_title ) :
?>
<div class="bg-brand">
    <div class="container mx-auto py-20 text-white">
        <div class="lg:max-w-75/100">
            <?php echo custom_breadcrumbs(); ?>
            <h1 class="h2style text-white">
                <?php echo esc_html( get_the_title( $page_id ) ); ?>
            </h1>

            <?php if ( ! empty( $banner_text ) ) : ?>
            <div class="text mt-5">
                <?php echo wp_kses_post( $banner_text ); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>