<?php
// Ensure editor styles are enabled so the wrapper class exists
add_action('after_setup_theme', function () {
  add_theme_support('editor-styles');
});

add_filter('block_editor_settings_all', function ($settings) {
  // tweak these to taste
  $contentWidth = '760px';
  $wideWidth    = '1200px';
  $gutter       = '24px';

  $css = <<<CSS
  /* Scope to the editor iframe */
  .editor-styles-wrapper{
    --content-width: {$contentWidth};
    --wide-width: {$wideWidth};
    --gutter: {$gutter};
    padding-left: var(--gutter);
    padding-right: var(--gutter);
  }

  /* Post title wrapper (new classnames) */
  .editor-styles-wrapper .edit-post-visual-editor__post-title-wrapper,
  .editor-styles-wrapper .editor-visual-editor__post-title-wrapper,
  .editor-styles-wrapper .editor-post-title__block {
    max-width: var(--content-width);
    width: 100%;
    margin-left: auto;
    margin-right: auto;
    padding-left: 0;  /* keep the title aligned with content */
    padding-right: 0;
  }

  /* The title input itself */
  .editor-styles-wrapper .editor-post-title__input,
  .editor-styles-wrapper .wp-block-post-title {
    font-family: var(--font-heading, ui-sans-serif, system-ui, sans-serif);
    line-height: 1.2;
    margin-block: 1.5rem;
    font-size: clamp(2rem, 2vw + 1.5rem, 3rem);
  }

  /* Main content flow centered to content width */
  .editor-styles-wrapper .block-editor-block-list__layout.is-root-container,
  .editor-styles-wrapper .is-root-container,
  .editor-styles-wrapper .wp-block-post-content,
  .editor-styles-wrapper .block-editor-writing-flow {
    max-width: var(--content-width);
    width: 100%;
    margin-left: auto;
    margin-right: auto;
  }

  /* Alignment variants */
  .editor-styles-wrapper .alignwide { max-width: var(--wide-width); }
  .editor-styles-wrapper .alignfull {
    max-width: none; width: 100%;
    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
  }

  /* Comfortable default block spacing */
  .editor-styles-wrapper .wp-block { margin-block: 1.5rem; }
  CSS;

  // Add as an editor style so it loads inside the iframe
  $settings['styles'][] = [ 'css' => $css ];
  return $settings;
});