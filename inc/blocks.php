<?php
add_action('acf/init', function () {
    if (!function_exists("acf_register_block_type")) {
        return;
    }

    $url = get_stylesheet_directory_uri();
	$icon_svg_path = get_stylesheet_directory() . '/assets/images/wordpress-theme-icon-black.svg';
	$icon_svg = file_exists($icon_svg_path) ? file_get_contents($icon_svg_path) : 'admin-generic';

    function get_block_start($block_name = null) {
        // Increment block index
        $block_number = get_current_block_number();
    
        $white_text = get_field('white_text') ? 'text-white' : null;
        $background_colour = get_field('background_colour');
        $background_colour_outer = get_field('background_colour_outer');
        $bg_class = $background_colour && $background_colour != 'None' ? 'bg-container-'.sanitize_title($background_colour) : null;
        $bg_outer_class = $background_colour_outer && $background_colour_outer != 'None' ? 'bg-'.sanitize_title($background_colour_outer) : null;
        $row_slug = get_field('row_slug') ? sanitize_title(get_field('row_slug')) : null;
    
        $top_padding    = get_field('padding_top');     // "Small" | "Medium" | "Large" | "None" | null
        $bottom_padding = get_field('padding_bottom');  // same

        $map = [
        'small' => 'sm',
        'medium'=> 'md',
        'large' => 'lg',
        'none'  => 'none',
        ];

        // normalise
        $tp = $top_padding    ? strtolower(trim($top_padding))    : null;
        $bp = $bottom_padding ? strtolower(trim($bottom_padding)) : null;

        // build classes
        $pad_classes = [];
        if ($tp && $bp && isset($map[$tp], $map[$bp]) && $tp === $bp) {
        // both set and equal → collapse to pad-y-*
        $pad_classes[] = 'pad-y-' . $map[$tp];
        } else {
        if ($tp && isset($map[$tp])) $pad_classes[] = 'pad-top-' . $map[$tp];
        if ($bp && isset($map[$bp])) $pad_classes[] = 'pad-bottom-' . $map[$bp];
        }

        $pad_classes_str = implode(' ', $pad_classes);

        $heading_tag  = get_field('heading_tag');
        $h_style = get_field('heading_style');
        $button_style = get_field('button_style');
        $h_tag = $heading_tag ?: 'h2';
    
        // Generate CSS classes for padding
        $tp_class = $top_padding ? strtolower($top_padding) . '-padding-top' : null;
        $bp_class = $bottom_padding ? strtolower($bottom_padding) . '-padding-bottom' : null;
    
        // Start the block content and include block count
        $block_start_html = '<div '.($block_name ? 'block-type="'.$block_name.'"' : null).' data-block-number="' . $block_number . '" class="custom-block ' . trim($pad_classes_str .' '. $white_text .' '. $bg_class.' '.$bg_outer_class) . '"> '.( $row_slug ? '<div class="anchor-link"id="'. $row_slug.'"></div>' : null);
        
        // Return both HTML and block number
        return array(
            'html' => $block_start_html,
            'number' => $block_number,
            'button-style' => $button_style,
            'h-tag' => $h_tag,
            'h-style' => $h_style,
        );
    }
    
    function get_block_end() {
      $html = '</div>';
  
      ob_start();
      // Looks for templates/call-us-cta.php in child theme first, then parent
      get_template_part('templates/call-us-cta');
      $cta = ob_get_clean();
  
      return $html . $cta;
  }
  
    
    // Custom function to track block index
    function get_current_block_number() {
        static $block_index = 0; // Start from 0
        return ++$block_index;
    }

    /**
   * Easy ACF block registration for wordpress-theme + Vite + Tailwind.
   * Usage examples at the bottom.
   *
   * Requirements:
   * - Helpers present: wordpress-theme_vite_dev_running(), wordpress-theme_vite_asset(), and either
   *   wordpress-theme_vite_origin() or wordpress-theme_vite_dev_origin() (we auto-detect).
   */

  // --- Compatibility shim for origin helper (supports both names)
  if (!function_exists('wordpress-theme__vite_origin_compat')) {
    function wordpress-theme__vite_origin_compat(): string {
      if (function_exists('wordpress-theme_vite_origin'))     return (string) wordpress-theme_vite_origin();
      if (function_exists('wordpress-theme_vite_dev_origin')) return (string) wordpress-theme_vite_dev_origin();
      return 'http://localhost:5173';
    }
  }

  /**
   * Register one ACF block with sensible defaults.
   *
   * @param array $args {
   *   @type string      $slug            Required. e.g. 'hero'
   *   @type string      $title           Optional. e.g. __('Hero','wordpress-theme')
   *   @type string      $icon            Optional. Dashicon slug. Default 'layout'
   *   @type string      $category        Optional. Default 'widgets'
   *   @type string      $render_template Optional. Default "blocks/{slug}/render.php"
   *   @type string      $vite_entry      Optional. Default "blocks/{slug}/index"
   *   @type array       $supports        Optional. Default ['align'=>true,'jsx'=>true]
   *   @type string      $mode            Optional. Default 'preview'
   *   @type array       $extra           Optional. Any other acf_register_block_type() args merged in.
   * }
   */
  if (!function_exists('wordpress-theme_register_acf_block')) {
    function wordpress-theme_register_acf_block(array $args): void {
      if (!function_exists('acf_register_block_type')) return;

      if (empty($args['slug'])) {
        trigger_error('wordpress-theme_register_acf_block: Missing required "slug".', E_USER_WARNING);
        return;
      }

      $slug     = sanitize_title($args['slug']);
      $name     = 'wordpress-theme-' . $slug;
      $title    = $args['title']    ?? ucwords(str_replace(['-', '_'], ' ', $slug));
      $icon     = 'layout';
      $category = $args['category'] ?? 'widgets';
      $mode     = $args['mode']     ?? 'edit';
      $supports = $args['supports'] ?? ['align' => true, 'jsx' => true];

      // Derived paths
      $render_template = $args['render_template'] ?? "blocks/{$slug}/render.php";
      $vite_entry      = $args['vite_entry']      ?? "blocks/{$slug}/index"; // key used in manifest

      // Build enqueue callback
      $enqueue_cb = function () use ($slug, $vite_entry) {
        static $printed_hmr = false;
        $dev = function_exists('wordpress-theme_vite_dev_running') && wordpress-theme_vite_dev_running();

        if ($dev) {
          // Print HMR client once, then this block’s entry
          $origin = wordpress-theme__vite_origin_compat();
          if (!$printed_hmr) {
            echo '<script type="module" src="' . esc_url($origin . '/@vite/client') . '"></script>' . "\n";
            $printed_hmr = true;
          }
          echo '<script type="module" src="' . esc_url($origin . '/src/' . $vite_entry . '.js') . '"></script>' . "\n";
          return;
        }

        // Build: enqueue CSS then JS from manifest
        if (function_exists('wordpress-theme_vite_asset')) {
          $style = wordpress-theme_vite_asset($vite_entry, 'css');
          if ($style) {
            wp_enqueue_style('wordpress-theme-' . $slug, $style, [], null);
          }

          $script = wordpress-theme_vite_asset($vite_entry, 'js');
          if ($script) {
            $handle = 'wordpress-theme-' . $slug;
            wp_enqueue_script($handle, $script, [], null, true);
            // Ensure module type
            add_filter('script_loader_tag', function ($tag, $h) use ($handle) {
              return $h === $handle ? str_replace('<script ', '<script type="module" ', $tag) : $tag;
            }, 10, 2);
          }
        }
      };

      // Merge extras
      $extra = $args['extra'] ?? [];

      acf_register_block_type(array_merge([
        'name'            => $name,
        'title'           => $title,
        'icon'            => $icon,
        'category'        => $category,
        'mode'            => $mode,
        'supports'        => $supports,
        'render_template' => $render_template,
        'enqueue_assets'  => $enqueue_cb,
        // nice-to-haves you can override via 'extra'
        'keywords'        => [$slug, 'wordpress-theme', 'tailwind'],
        'api_version'     => 2,
      ], $extra));
    }
  }

  /**
   * Convenience: register multiple blocks in one call.
   *
   * @param array $list Array of arg arrays acceptable to wordpress-theme_register_acf_block().
   */
  if (!function_exists('wordpress-theme_register_acf_blocks')) {
    function wordpress-theme_register_acf_blocks(array $list): void {
      foreach ($list as $args) { wordpress-theme_register_acf_block($args); }
    }
  }
      
});