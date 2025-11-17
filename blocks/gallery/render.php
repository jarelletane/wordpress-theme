<?php
$block   = get_block_start('gallery');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'];
$button_style =  'btn large '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$text   = get_field('text');
$gallery   = get_field('gallery'); ?>

<div class="gallery container mx-auto">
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

    <?php if ($gallery) : ?>
    <div class="gallery">
        <?php foreach ($gallery as $i => $image) : ?>
        <?php
      // Start a new row every 5 items
      if ($i % 5 === 0) {
          $row = intdiv($i, 5);
          $is_even_row = ($row % 2) === 0;

          // Row templates:
          $grid_cols = $is_even_row
          ? 'xl:grid-cols-[1fr_1.6fr_1fr_1.6fr_1fr]'
          : 'xl:grid-cols-[1.6fr_1fr_1.6fr_1fr_1.6fr]';

          echo '<div class="grid grid-cols-1 ' . $grid_cols . ' gap-5 my-4">';
      }

      // Determine this slot’s expected orientation by column position within the row
      $col = $i % 5;
      $is_even_row = (intdiv($i, 5) % 2) === 0;
      $expected = $is_even_row
          ? (in_array($col, [0, 2, 4]) ? 'portrait' : 'landscape') // P,L,P,L,P
          : (in_array($col, [0, 2, 4]) ? 'landscape' : 'portrait'); // L,P,L,P,L

      // Aspect ratios per expected orientation
      $aspect = $expected === 'portrait' ? '' : '';
      ?>
        <a href="<?= esc_url($image['url']); ?>" class="glightbox block" data-gallery="gallery-group" data-type="image">
            <?= get_custom_image($image, 'object-cover w-full h-[278px] ease-in-out duration-300 hover:opacity-80'); ?>
        </a>
        <?php
      // Close the row after 5 items
      if ($col === 4) {
          echo '</div>';
      }
      ?>
        <?php endforeach; ?>

        <?php
    // If the last row wasn't closed (gallery length not multiple of 5), close it
    if (count($gallery) % 5 !== 0) {
        echo '</div>';
    }
    ?>
    </div>
    <?php endif; ?>

</div>

<?php
echo get_block_end(); ?>