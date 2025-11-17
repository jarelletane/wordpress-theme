<?php 
$block = get_block_start('acf-block');
$start = $block['html'];
$block_number = $block['number'];
$heading_tag = get_field('heading_tag');
$h_tag = $heading_tag ? $heading_tag : 'h2';

echo $start;

// Block fields
$field = get_field('field');



echo get_block_end();
?>