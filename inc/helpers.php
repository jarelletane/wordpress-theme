<?php
function get_button($link, $classes = null) {
    if ($link) { 
        $link_url = $link['url'];
        $link_title = $link['title'];
        $link_target = $link['target'] ? $link['target'] : '_self';
        
        // Start output buffering
        ob_start();
        ?>
<a data-glightbox-global class="<?php echo esc_attr($classes); ?>" href="<?php echo esc_url($link_url); ?>"
    target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
<?php
        // Get the buffered content
        $button_html = ob_get_clean();
        
        return $button_html;
    }
    
    return ''; // Return an empty string if $link is not set
}

function get_button_link($link, $title = '', $classes = '', $target = '') {
    if ($link) {
        // Start output buffering
        ob_start();
        ?>
<a <?php echo $classes ? 'class="' . esc_attr($classes) . '"' : ''; ?> href="<?php echo esc_url($link); ?>"
    target="<?php echo $target ? $target : '_self'; ?>"><?php echo esc_html($title); ?></a>
<?php
        // Get the buffered content
        $button_html = ob_get_clean();
        
        return $button_html;
    }

    return ''; // Return an empty string if $link is not set
}

function duplicate_array($array, $min) {
    $array_count = count($array);
    if ($array_count < $min) {
        $elements_to_add = $min - $array_count;
        for ($i = 0; $i < $elements_to_add; $i++) {
            $array[] = $array[$i % $array_count];
        }
    }
    return $array;
}

function get_email($div = false) {
    $email = get_field('email', 'option');
    if (!$email) return '';

    $safe_email = antispambot($email);
    if($div) {
        return '<div><a class="email-link" href="mailto:' . $safe_email . '">' . $safe_email . '</a></div>';
    } else {
        return '<a class="email-link" href="mailto:' . $safe_email . '">' . $safe_email . '</a>';
    }
}

function get_phone_link($number_only = false, $show_icon = false, $phone = null, $c_classes = null) {
    // Get phone from ACF option
    $raw = $phone ? $phone : get_field('phone', 'option');
    if (!$raw || !is_string($raw)) return null;

    $display = trim($raw);

    // Prefer digits in parentheses (common with vanity numbers)
    $parenDigits = '';
    if (preg_match_all('/\(([^)]*)\)/', $raw, $m)) {
        $candidates = array_map(fn($s) => preg_replace('/\D+/', '', $s), $m[1]);
        usort($candidates, fn($a,$b) => strlen($b) <=> strlen($a));
        $parenDigits = $candidates[0] ?? '';
    }

    // Convert letters -> digits and strip non-digits
    $trans = [
        'A'=>'2','B'=>'2','C'=>'2','D'=>'3','E'=>'3','F'=>'3',
        'G'=>'4','H'=>'4','I'=>'4','J'=>'5','K'=>'5','L'=>'5',
        'M'=>'6','N'=>'6','O'=>'6','P'=>'7','Q'=>'7','R'=>'7','S'=>'7',
        'T'=>'8','U'=>'8','V'=>'8','W'=>'9','X'=>'9','Y'=>'9','Z'=>'9'
    ];
    $upper           = strtoupper($raw);
    $lettersToDigits = strtr($upper, $trans);
    $allDigits       = preg_replace('/\D+/', '', $lettersToDigits);

    // Extension: x123, ext 123, #123
    $ext = '';
    if (preg_match('/(?:ext\.?|x|#)\s*(\d+)/i', $raw, $mx)) {
        $ext = $mx[1];
    }

    // Preserve leading +
    $hasPlus = (bool) preg_match('/^\s*\+/', $raw);

    // Final dialable number
    $number = $parenDigits !== '' ? $parenDigits : $allDigits;
    if ($number === '') return null;

    // tel: URI stays compact
    $tel = 'tel:' . ($hasPlus ? '+' : '') . $number . ($ext !== '' ? ';ext=' . $ext : '');

    // ---- Display text ----
    if ($number_only) {
        $text = wordpress-theme_format_au_number_with_spaces($hasPlus, $number);
        if ($ext !== '') $text .= ' x' . $ext;
    } else {
        $text = $display; // original formatting
    }

    // ---- Classes ----
    $classes = ['phone-btn'];
    if ($show_icon) $classes[] = 'phone-icon'.' '.$c_classes;

    return '<a class="' . esc_attr(implode(' ', $classes)) . '" href="' . esc_attr($tel) . '">' . esc_html($text) . '</a>';
}

/**
 * Format AU numbers with spaces for readability (display only).
 * Handles 1800/1300/1900, 13xx, mobiles, landlines, and +61 forms.
 */
function wordpress-theme_format_au_number_with_spaces($hasPlus, $digits) {
    // +61 handling
    if ($hasPlus && str_starts_with($digits, '61')) {
        $rest = substr($digits, 2);

        // 61 4xx xxx xxx (mobiles)
        if (preg_match('/^4\d{8}$/', $rest)) {
            return '+61 ' . substr($rest,0,1) . substr($rest,1,2) . ' ' . substr($rest,3,3) . ' ' . substr($rest,6,3);
        }
        // 61 [2,3,7,8] xxxx xxxx (landlines)
        if (preg_match('/^[2378]\d{8}$/', $rest)) {
            return '+61 ' . substr($rest,0,1) . ' ' . substr($rest,1,4) . ' ' . substr($rest,5,4);
        }
        // 61 1800 xxx xxx / 61 1300 xxx xxx / 61 1900 xxx xxx
        if (preg_match('/^(1[389]00)(\d{3})(\d{3})$/', $rest, $m)) {
            return '+61 ' . $m[1] . ' ' . $m[2] . ' ' . $m[3];
        }
        // 61 13 xx xx
        if (preg_match('/^(13)(\d{2})(\d{2})$/', $rest, $m)) {
            return '+61 ' . $m[1] . ' ' . $m[2] . ' ' . $m[3];
        }
        // Fallback: +61 plus grouped rest
        return '+61 ' . wordpress-theme_chunk_fallback($rest);
    }

    // National formats
    // 1800/1300/1900 xxxxxx => 1800 xxx xxx
    if (preg_match('/^(1[389]00)(\d{3})(\d{3})$/', $digits, $m)) {
        return $m[1] . ' ' . $m[2] . ' ' . $m[3];
    }
    // 13 xxxx => 13 xx xx
    if (preg_match('/^(13)(\d{2})(\d{2})$/', $digits, $m)) {
        return $m[1] . ' ' . $m[2] . ' ' . $m[3];
    }
    // Mobile: 04xx xxx xxx
    if (preg_match('/^(04\d{2})(\d{3})(\d{3})$/', $digits, $m)) {
        return $m[1] . ' ' . $m[2] . ' ' . $m[3];
    }
    // Landline: 0[2,3,7,8] xxxx xxxx
    if (preg_match('/^(0[2378])(\d{4})(\d{4})$/', $digits, $m)) {
        return $m[1] . ' ' . $m[2] . ' ' . $m[3];
    }

    // Fallback: group nicely (e.g., 10 digits => 4-3-3 like 1800 numbers, else 3s)
    return wordpress-theme_chunk_fallback($digits);
}

function wordpress-theme_chunk_fallback($digits) {
    $len = strlen($digits);
    if ($len === 10) {
        return substr($digits,0,4) . ' ' . substr($digits,4,3) . ' ' . substr($digits,7,3);
    }
    // generic 3-3-3… grouping
    return trim(implode(' ', str_split($digits, 3)));
}

function get_contact() {
    $contact = get_field('contact_page', 'option') ?? null;
    return $contact;
}

function get_logo() {
    $logo = get_field('logo', 'option') ?? null;
    if($logo): 
        $logo_img = '<img width="'.esc_attr($logo['width']).'" height="'.esc_attr($logo['height']).'" src="'.esc_url($logo['url']).'" alt="'.esc_attr($logo['alt']).'" />';
        return $logo_img;
    else:
        return null;
    endif;
}

//get content from post with formatting
function get_content_with_formatting($content){
    $content = apply_filters('the_content', $content);
    $content = str_replace(']]>', ']]&gt;', $content);
    return $content;
}

//accordion
function get_accordion($accordion) {
    if ($accordion && is_array($accordion)) {
        $output = '<div class="accordion-container">';
        foreach ($accordion as $row) {
            $heading = $row['heading'];
            $content = $row['content'];
            $output .= '<div class="accordion-item">';
            $output .= '<div class="accordion-heading"><h3>' . $heading . '</h3><div class="toggle"></div></div>';
            $output .= '<div class="accordion-content" style="display:none;">' . $content . '</div>';
            $output .= '</div>';
        }
        $output .= '</div>';
        return $output;
    }
    return ''; // Return an empty string if $accordion is not valid
}

function wp_get_menu_array($current_menu) {
    $array_menu = wp_get_nav_menu_items($current_menu);

    if (!is_array($array_menu)) {
        return []; // Or handle error appropriately
    }

    $menu = [];

    foreach ($array_menu as $m) {
        if (empty($m->menu_item_parent)) {
            $menu[$m->ID] = [
                'ID'       => $m->ID,
                'title'    => $m->title,
                'url'      => $m->url,
                'children' => [],
            ];
        }
    }

    foreach ($array_menu as $m) {
        if ($m->menu_item_parent && isset($menu[$m->menu_item_parent])) {
            $menu[$m->menu_item_parent]['children'][$m->ID] = [
                'ID'    => $m->ID,
                'title' => $m->title,
                'url'   => $m->url,
            ];
        }
    }

    return $menu;
}

// Get menu name
function get_menu_name($slug) {
    $menu_location = $slug;
    $locations = get_nav_menu_locations();
    $menu_id = $locations[$menu_location];
    $menu_object = wp_get_nav_menu_object($menu_id);
    $full_menu_name = $menu_object->name;
    $menu_name = preg_replace('/\s*\(.*?\)$/', '', $full_menu_name);
    return $menu_name;
}

// Get button list
function get_button_list($buttons) {
    $html = '';
    if($buttons) {
        $html .= '<div class="button-list d-flex flex-column flex-lg-row mt-5">';
        $count = 1;
        foreach ($buttons as $button) {
            $html .= '<div>';
            $link = isset($button['link']) ? $button['link'] : null;
            $style = $count === 2 ? ' btn-yellow-outline ms-lg-3' : ' btn-yellow';
            $html .= get_button($link, 'btn my-2 my-lg-0'.$style);
            $html .= '</div>';
        $count++; }
        $html .= '</div>';
    }
    return $html;
}

function custom_excerpt($limit) {
    $content = explode(' ', get_the_content(), $limit + 1);

    if (count($content) > $limit) {
        array_pop($content); // Remove last word if it exceeds the limit
        $content = implode(" ", $content) . '...';
    } else {
        $content = implode(" ", $content);
    }

    return $content;
}

function custom_breadcrumbs() {
    if (is_front_page()) return;

    global $post;

    echo '<nav class="breadcrumbs">';
    echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';

    if (is_home()) {
        echo '<span class="current">News</span>';

    } elseif (is_singular()) {
        $post_type = get_post_type();
        $post_type_obj = get_post_type_object($post_type);

        // Handle custom post types (e.g. "industries")
        if ($post_type !== 'page') {
            if ($post_type === 'post') {
                echo '<a href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">News</a>';
            } elseif (!empty($post_type_obj->has_archive)) {
                // Custom archive title override
                $archive_link = get_post_type_archive_link($post_type);
                $archive_title = $post_type === 'industries' ? 'Industries We Serve' : $post_type_obj->labels->name;
                echo '<a href="' . esc_url($archive_link) . '">' . esc_html($archive_title) . '</a>';
            }
        }

        // Page hierarchy (if applicable)
        if (is_page() && $post->post_parent) {
            $breadcrumbs = [];
            $parent_id = $post->post_parent;
            while ($parent_id) {
                $page = get_post($parent_id);
                $breadcrumbs[] = '<a href="' . esc_url(get_permalink($page->ID)) . '">' . esc_html(get_the_title($page->ID)) . '</a>';
                $parent_id = $page->post_parent;
            }
            echo implode('', array_reverse($breadcrumbs));
        }

        // Current post title
        echo '<span class="current">' . esc_html(get_the_title()) . '</span>';

    } elseif (is_post_type_archive()) {
        $post_type_obj = get_queried_object();
        if ($post_type_obj && isset($post_type_obj->labels->name)) {
            $archive_title = $post_type_obj->labels->name;
        } else {
            $archive_title = post_type_archive_title('', false);
        }
        echo '<span class="current">' . esc_html($archive_title) . '</span>';

    } elseif (is_category() || is_tag() || is_tax()) {
        $term = get_queried_object();
        $post_type = get_post_type() ?: 'post';

        if ($post_type === 'post') {
            echo '<a href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">News</a>';
        } elseif ($archive_link = get_post_type_archive_link($post_type)) {
            $post_type_obj = get_post_type_object($post_type);
            $archive_title = $post_type === 'industries' ? 'Industries We Serve' : $post_type_obj->labels->name;
            echo '<a href="' . esc_url($archive_link) . '">' . esc_html($archive_title) . '</a>';
        }

        echo '<span class="current">' . esc_html(single_term_title('', false)) . '</span>';

    } elseif (is_author()) {
        echo '<a href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">News</a>';
        $author = get_userdata(get_query_var('author'));
        echo '<span class="current">Author: ' . esc_html($author->display_name) . '</span>';

    } elseif (is_search()) {
        echo '<a href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">News</a>';
        echo '<span class="current">Search results for: ' . esc_html(get_search_query()) . '</span>';

    } elseif (is_404()) {
        echo '<span class="current">Error 404</span>';
    }

    echo '</nav>';
}


function render_pagination_navigation($pagination_class = 'gallery-pagination', $next_button_class = 'button-next', $prev_button_class = 'button-prev', $hide = false, $hide_pag = false) {
    ?>
<?php if(!$hide_pag): ?>
<div class="pagination-container d-flex justify-content-center align-items-center">
    <div class="<?php echo esc_attr($pagination_class); ?> pagnination-def"></div>
</div>
<?php 
endif;
if(!$hide): ?>
<div class="swiper-arrows mb-4">
    <div class="<?php echo esc_attr($prev_button_class); ?> button-prev">
        <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53">
            <g id="Group_188" data-name="Group 188" transform="translate(-987 -2865.999)">
                <g id="Ellipse_8" data-name="Ellipse 8" transform="translate(1040 2918.999) rotate(180)" fill="none"
                    stroke="#195a6b" stroke-width="1">
                    <circle cx="26.5" cy="26.5" r="26.5" stroke="none" />
                    <circle cx="26.5" cy="26.5" r="26" fill="none" />
                </g>
                <path id="arrow-right-solid_2_" data-name="arrow-right-solid (2)"
                    d="M11.5,69.551a.84.84,0,0,0,0-1.187L7.3,64.171a.84.84,0,0,0-1.187,1.187L8.88,68.12H.839a.839.839,0,1,0,0,1.677H8.877L6.117,72.56A.84.84,0,0,0,7.3,73.747L11.5,69.554Z"
                    transform="translate(1020.064 2961.762) rotate(180)" fill="#195a6b" />
            </g>
        </svg>
    </div>
    <div class="<?php echo esc_attr($next_button_class); ?> button-next">
        <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53">
            <g id="Group_187" data-name="Group 187" transform="translate(-1049 -2865.999)">
                <g id="Ellipse_7" data-name="Ellipse 7" transform="translate(1049 2865.999)" fill="none"
                    stroke="#195a6b" stroke-width="1">
                    <circle cx="26.5" cy="26.5" r="26.5" stroke="none" />
                    <circle cx="26.5" cy="26.5" r="26" fill="none" />
                </g>
                <path id="arrow-right-solid_2_" data-name="arrow-right-solid (2)"
                    d="M11.5,69.551a.84.84,0,0,0,0-1.187L7.3,64.171a.84.84,0,0,0-1.187,1.187L8.88,68.12H.839a.839.839,0,1,0,0,1.677H8.877L6.117,72.56A.84.84,0,0,0,7.3,73.747L11.5,69.554Z"
                    transform="translate(1068.936 2823.236)" fill="#195a6b" />
            </g>
        </svg>

    </div>
</div>
<?php
    endif;
}

function get_social_links() {
    if (!have_rows('social_icons', 'option')) return '';

    $output = '<ul class="social-links">';

    while (have_rows('social_icons', 'option')) {
        the_row();
        $icon = get_sub_field('icon'); 
        $url = get_sub_field('url');

        if ($url && $icon) {
            $icon_html = wp_get_attachment_image($icon['ID'], 'full', false, ['alt' => $icon['alt'] ?? 'Social Icon']);
            $output .= '<li class="mr-2"><a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . $icon_html . '</a></li>';
        }
    }

    $output .= '</ul>';
    return $output;
}

function render_gallery_swiper($gallery, $number = 1, $column_class = 'col-xl-7', $slider_class = 'textWithContentSlider', $wrapper_class = '', $aos = true, $include_heading_check = false, $text = '', $heading = '') {
    if (empty($gallery)) return;

    $gallery_count = is_array($gallery) ? count($gallery) : 0;
 
    $aos_attrs = $aos ? ' data-aos="fade-up" data-aos-delay="200"' : '';
    //$inner_class = ($include_heading_check && ($text || $heading)) ? 'pe-xl-5' : '';
    $inner_class = '';

    echo '<div class="' . esc_attr($column_class) . '"' . $aos_attrs . '>';
    echo '<div class="' . esc_attr($inner_class) . '">';
    echo '<div class="swiper ' . esc_attr($slider_class) . ' swiperNum-' . esc_attr($slider_class) . '-' . intval($number) . ' ' . esc_attr($wrapper_class) . '">';

    // Navigation
    $gallery_count > 1 ? render_pagination_navigation('gallery-pagination', 'button-next', 'button-prev', false, true) : null;

    // Slides
    echo '<div class="swiper-wrapper mt-4 mt-xl-0">';
    foreach ($gallery as $image) {
        echo '<div class="swiper-slide">';
        echo get_custom_image($image);
        echo '</div>';
    }
    echo '</div>';

    echo '<div class="slider-pagination mt-3"></div>';
    echo '</div>'; // .swiper
    echo '</div>'; // .pe-xl-5 or default
    echo '</div>'; // .col-xl-7
}

function render_tab_swiper($gallery, $number = 1, $column_class = 'col-xl-7', $slider_class = 'textWithContentSlider', $wrapper_class = '', $aos = true, $include_heading_check = false, $text = '', $heading = '') {
    if (empty($gallery)) return;

    $aos_attrs = $aos ? ' data-aos="fade-up" data-aos-delay="200"' : '';
    //$inner_class = ($include_heading_check && ($text || $heading)) ? 'pe-xl-5' : '';
    $inner_class = '';

    echo '<div class="' . esc_attr($column_class) . '"' . $aos_attrs . '>';
    echo '<div class="' . esc_attr($inner_class) . '">';
    echo '<div class="swiper ' . esc_attr($slider_class) . ' swiperNum-' . esc_attr($slider_class) . '-' . intval($number) . ' ' . esc_attr($wrapper_class) . '">';

    // Slides
    echo '<div class="swiper-wrapper">';
    foreach ($gallery as $image) {
        echo '<div class="swiper-slide">';
        echo get_custom_image($image);
        echo '</div>';
    }
    echo '</div>'; // .swiper-wrapper

    // Title tabs (replacing pagination)
    echo '<div class="slider-tabs mt-4 d-flex flex-wrap justify-content-center gap-2">';
    foreach ($gallery as $index => $image) {
        $image_title = is_array($image) && !empty($image['title']) ? $image['title'] : 'Slide ' . ($index + 1);
        echo '<button type="button" class="badge tab-slide-btn'.($index === 0 ? ' active' : '').'" data-slide-index="' . esc_attr($index) . '">' . esc_html($image_title) . '</button>';
    }
    echo '</div>';

    echo '</div>'; // .swiper
    echo '</div>'; // .inner wrapper
    echo '</div>'; // .column class
}

/**
 * Get the WordPress Posts page info.
 * - If a static Posts page is set, returns its ID, title, and URL.
 * - If not set (“Your latest posts”), falls back to home URL and a default title.
 */
function wordpress-theme_get_posts_page(): array {
    $id = (int) get_option('page_for_posts');

    if ($id) {
        return [
            'id'    => $id,
            'title' => get_the_title($id),
            'url'   => get_permalink($id),
        ];
    }

    // Fallback when “Your latest posts” is active (no dedicated page)
    return [
        'id'    => 0,
        'title' => __('Latest Posts', 'wordpress-theme'),
        'url'   => home_url('/'),
    ];
}

/**
 * Returns the ACF Options "address" group formatted as:
 *   (optional when $full) PREFIX + TITLE (as <h5>)
 *   (optional when $full) SUBTITLE
 *   Street
 *   Street line 2
 *   Suburb, STATE POSTCODE[, COUNTRY]
 * If a "url" subfield exists, wraps the whole thing in a link.
 *
 * Usage:
 *   echo get_address();                   // compact
 *   echo get_address(null, true);         // full (adds prefix + subtitle)
 */
function get_address($address = null, $full = false): string {
    if (!function_exists('get_field')) return '';

    $addr = $address ?: get_field('address', 'option');
    if (!is_array($addr)) return '';

    // Fields
    $prefix         = isset($addr['prefix'])         ? trim((string)$addr['prefix'])          : '';
    $title          = isset($addr['title'])          ? trim((string)$addr['title'])           : '';

    // Get raw text, then build a safe HTML span for output
    $subtitle_text = isset($addr['subtitle']) ? trim((string)$addr['subtitle']) : '';
    $subtitle_html = $subtitle_text !== '' ? '<span class="subtitle">' . esc_html($subtitle_text) . '</span>' : '';

    $street         = isset($addr['street'])         ? trim((string)$addr['street'])          : '';
    $street_line_2  = isset($addr['street_line_2'])  ? trim((string)$addr['street_line_2'])   : '';
    $suburb         = isset($addr['suburb'])         ? trim((string)$addr['suburb'])          : '';
    $state          = isset($addr['state'])          ? strtoupper(trim((string)$addr['state'])) : '';
    $postcode       = isset($addr['postcode'])       ? trim((string)$addr['postcode'])        : '';
    $country        = isset($addr['country'])        ? strtoupper(trim((string)$addr['country'])) : ''; // optional
    $url            = isset($addr['url'])            ? trim((string)$addr['url'])             : '';

    // Build address lines:
    // 1) (full only) subtitle (line)
    // 2) Street
    // 3) Street line 2 (if present)
    // 4) Suburb, STATE POSTCODE[, COUNTRY]
    $lines = [];

    // Full mode: show subtitle above the postal lines (below heading)
    if ($full && $subtitle_text !== '') {
        $lines[] = $subtitle_html;
    }

    if ($street !== '')        $lines[] = esc_html($street);
    if ($street_line_2 !== '') $lines[] = esc_html($street_line_2);

    $region = trim(implode(' ', array_filter([$state, $postcode], fn($v) => $v !== '')));
    if ($suburb !== '' && $region !== '') {
        $lines[] = esc_html($suburb . ', ' . $region);
    } elseif ($suburb !== '') {
        $lines[] = esc_html($suburb);
    } elseif ($region !== '') {
        $lines[] = esc_html($region);
    }

    // Append COUNTRY to the final line if provided
    if ($country !== '' && !empty($lines)) {
        $last = array_pop($lines);
        $last .= ', ' . esc_html($country);
        $lines[] = $last;
    }

    // Heading: title (existing behaviour), with prefix prepended in full mode
    $heading_text = $title;
    if ($full && $prefix !== '') {
        $heading_text = trim($prefix . ' ' . $heading_text);
    }
    $title_html = $heading_text !== '' ? '<h5>' . esc_html($heading_text) . '</h5>' : '';

    // Nothing at all?
    if ($title_html === '' && empty($lines)) return '';

    $address_html = implode('<br>', $lines);
    $html = $title_html . $address_html;

    // Optional: make the whole block clickable if URL provided
    if ($url !== '') {
        $html = '<a href="' . esc_url($url) . '" target="_blank" rel="noopener">' . $html . '</a>';
    }

    return $html;
}


/**
 * Smart Title Case (aka "Capitalized Case" for titles)
 * - Lowercases “small words” unless first/last.
 * - Preserves acronyms (API, SEO, HTML, LTM, GMK, etc.).
 * - Preserves brand/proper-case via $preserve_map (e.g., ShapeCUT, WordPress).
 * - Handles hyphenated words and O'Connor-style names.
 */
function ifx_title_case(
    string $str,
    array $preserve_map = [],
    array $acronyms = [],
    array $small_words = []
): string {
    if ($str === '') return $str;

    // Defaults
    if (!$acronyms) {
        $acronyms = ['API','SEO','PPC','CAD','CNC','CMS','PHP','HTML','CSS','JS','JSON','XML','SQL','DNS','SMTP','SPF','DKIM','DMARC','ABN','GST','AWS','PDF','URL','LTM','GMK','LR','AC','RT','AT','RHD','WP'];
    }
    if (!$small_words) {
        // AU/UK-ish stop list; adjust to taste
        $small_words = [
            'a','an','and','as','at','but','by','for','from','in','into','of','on','onto','or','over','per','to','the','vs','via','with','without','nor','so','yet','up','off','out'
        ];
    }

    // Tokenise by whitespace (keep spaces)
    $tokens = preg_split('/(\s+)/u', $str, -1, PREG_SPLIT_DELIM_CAPTURE);
    $wordIdx = array_keys(array_filter($tokens, fn($t, $i) => $i % 2 === 0 && preg_match('/\p{L}/u', $t), ARRAY_FILTER_USE_BOTH));
    $firstWord = $wordIdx[0] ?? null;
    $lastWord  = $wordIdx[count($wordIdx)-1] ?? null;

    foreach ($tokens as $i => $tok) {
        if ($i % 2 === 1 || !preg_match('/\p{L}/u', $tok)) {
            continue; // whitespace or non-letters
        }

        $original = $tok;
        $lower    = mb_strtolower($tok, 'UTF-8');

        // Hyphenated handling: title-case each piece, but allow small-words inside to be lower unless first/last of the hyphenated token.
        $parts = preg_split('/(-)/u', $lower, -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($parts as $j => $part) {
            if ($part === '-') continue;
            $isFirstWhole = ($i === $firstWord);
            $isLastWhole  = ($i === $lastWord);

            $isSmall = in_array($part, $small_words, true);
            $capitalize = !$isSmall || $isFirstWhole || $isLastWhole;

            // Always title-case after an apostrophe (O'Connor) and for start if $capitalize
            if ($capitalize) {
                // Title-case first letter and letter after apostrophes
                $part = preg_replace_callback('/\b\p{L}|\G(?<=\')\p{L}/u', fn($m) => mb_strtoupper($m[0], 'UTF-8'), $part);
            } else {
                // keep small word lowercase
                // but still uppercase a letter after apostrophe (e.g., d’Artagnan)
                $part = preg_replace_callback('/(?<=\')\p{L}/u', fn($m) => mb_strtoupper($m[0], 'UTF-8'), $part);
            }
            $parts[$j] = $part;
        }
        $tok = implode('', $parts);

        // Reinsert
        $tokens[$i] = $tok;
    }

    $out = implode('', $tokens);

    // Preserve branded/proper-case words/phrases (case-insensitive replace)
    if ($preserve_map) {
        foreach ($preserve_map as $needle => $proper) {
            if ($needle === '') continue;
            $out = str_ireplace($needle, $proper, $out);
        }
    }

    // Preserve acronyms (word-bounded; keep original casing upper)
    foreach ($acronyms as $acr) {
        $out = preg_replace_callback('/\b' . preg_quote($acr, '/') . '\b/iu', fn($m) => strtoupper($m[0]), $out);
    }

    // Preserve crane/model codes like "LTM 1300-6.2", "GMK3060", "AC 6.300-1"
    $out = preg_replace_callback('/\b(?:LTM|GMK|LR|AC|RT|AT)\s*[\dA-Z][\dA-Z\.\-]*/iu', fn($m) => strtoupper($m[0]), $out);

    return trim($out);
}