<?php
$block   = get_block_start('team-members');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'] ?? 'h2';
$button_style =  'btn '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$text   = get_field('text');
$team_group_selector = get_field('team_group_selector');

if(!empty($team_group_selector)): ?>
<div class="team-members-all">
    <?php foreach($team_group_selector as $term_id) {
            $q = new WP_Query([
                'post_type'           => 'team-member',
                'posts_per_page'      => -1,
                'post_status'         => 'publish',
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true, // performance
                'tax_query'           => [
                    [
                        'taxonomy' => 'team-group',
                        'field'    => 'term_id', // using tag_ID from the URL
                        'terms'    => $term_id,
                    ],
                ],
            ]);
            $taxonomy = 'team-group';
            $term = get_term( $term_id, $taxonomy );
            // Get ACF term field (for terms, ACF key is "{$taxonomy}_{$term_id}")
            $address = get_field( 'address', "{$taxonomy}_{$term_id}" );
            if ($q->have_posts()) : ?>
    <div class="container mx-auto">
        <div class="grid gap-5 lg:gap-15 grid-cols-1">
            <?php if ($heading): ?>
            <<?= $h_tag; ?> class="<?php echo $h_style; ?>style mb-0">
                <?= $heading; ?>
            </<?= $h_tag; ?>>
            <?php endif;
            echo $text ? '<div class="text mt-4">'.$text.'</div>' : null; ?>
        </div>
        <div class="grid grid-cols-3 gap-6">
            <?php
        while ($q->have_posts()) : $q->the_post();
            get_template_part(
            'template-parts/team-member',
            'card',
            [
                'post_id'   => get_the_ID(),
                'btn_class' => $button_style,   // or 'btn btn-accent btn-outline'
                'btn_label' => 'Linkedin',
            ]
            );
        endwhile;
        wp_reset_postdata(); ?>
        </div>
    </div>
    <?php
        endif;
    } ?>
</div>
<?php endif;

echo get_block_end();