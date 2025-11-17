<?php
/**
 * Vite helpers: dev server detection + manifest loader (supports dist/manifest.json and dist/.vite/manifest.json)
 */
function wordpress-theme_vite_dev_origin() {
    $origin = getenv('VITE_DEV_ORIGIN');
    return $origin ?: 'http://localhost:5173';
}
function wordpress-theme_vite_dev_running($origin = null) {
    $origin = $origin ?: wordpress-theme_vite_dev_origin();
    $resp = wp_remote_get($origin . '/@vite', ['timeout' => 0.3, 'sslverify' => false]);
    return !is_wp_error($resp) && (int) wp_remote_retrieve_response_code($resp) === 200;
}
function wordpress-theme_vite_enqueue_dev() {
    $origin = wordpress-theme_vite_dev_origin();
    echo '<script type="module" src="'.esc_url($origin.'/@vite/client').'"></script>' . PHP_EOL;
    echo '<link rel="stylesheet" href="'.esc_url($origin.'/src/tailwind.css').'" />' . PHP_EOL;
    echo '<script type="module" src="'.esc_url($origin.'/src/app.jsx').'"></script>' . PHP_EOL;
}
function wordpress-theme_vite_manifest() {
    static $manifest = null;
    if ($manifest !== null) return $manifest;
    $root = get_stylesheet_directory() . '/dist';
    $candidates = [$root.'/manifest.json', $root.'/.vite/manifest.json'];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            $json = file_get_contents($file);
            $data = json_decode($json, true);
            if (is_array($data)) {
                $manifest = $data;
                return $manifest;
            }
        }
    }
    return null;
}
function wordpress-theme_vite_asset($needle, $type = 'js') {
    $m = wordpress-theme_vite_manifest();
    if (!$m) return null;

    // collect candidates
    $candidates = [];
    foreach ($m as $key => $info) {
        if (strpos($key, $needle) === false) continue;
        $candidates[] = ['key'=>$key, 'info'=>$info];
    }
    if (!$candidates) return null;

    // prefer NON-legacy keys
    usort($candidates, function($a,$b){
        $al = strpos($a['key'], 'legacy') !== false;
        $bl = strpos($b['key'], 'legacy') !== false;
        if ($al === $bl) return 0;
        return $al ? 1 : -1; // non-legacy first
    });

    $pick = $candidates[0]['info'];
    $file = isset($pick['file']) ? (string)$pick['file'] : '';
    $css  = (!empty($pick['css']) && is_array($pick['css'])) ? $pick['css'] : [];

    if ($type === 'js') {
        if ($file && preg_match('~\\.js($|\\?)~', $file)) {
            return get_stylesheet_directory_uri().'/dist/'.ltrim($file,'/');
        }
    } else {
        if (!empty($css[0])) {
            return get_stylesheet_directory_uri().'/dist/'.ltrim($css[0],'/');
        }
        if ($file && preg_match('~\\.css($|\\?)~', $file)) {
            return get_stylesheet_directory_uri().'/dist/'.ltrim($file,'/');
        }
    }
    return null;
}