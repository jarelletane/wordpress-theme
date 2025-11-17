<?php
// Fill the Country select with a full ISO country list and enable type-to-search (Select2 UI).
add_filter('acf/load_field/name=country', function ($field) {
  // If WooCommerce is active, you can pull its list (one-liner):
  if (function_exists('wc') && wc()->countries) {
    $field['choices'] = wc()->countries->get_countries(); // ['AU' => 'Australia', ...]
  } else {
    // Otherwise, load from a JSON file you ship with the theme (recommended).
    $json = get_stylesheet_directory() . '/data/countries.json'; // put file here
    $list = is_readable($json) ? json_decode(file_get_contents($json), true) : [];
    // Expect format: {"AU":"Australia","NZ":"New Zealand", ...}
    if (is_array($list)) {
      $field['choices'] = $list;
    }
  }

  // Nice UX
  $field['ui']          = 1;             // Select2 UI = searchable
  $field['allow_null']  = 1;             // allow clearing the selection
  $field['placeholder'] = 'Start typing a country…';

  // Choose what you want back: 'value' (e.g. "AU") or 'array' (both code + label)
  $field['return_format'] = 'value';

  return $field;
});