<?php
defined( 'ABSPATH' ) || exit;

function swissunihockey_block_config() {
    return swissunihockey_supported_components();
}

add_action( 'init', function () {
    wp_register_script( 'swissunihockey-editor', plugins_url( 'blocks/editor.js', __FILE__ ), array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n' ), '1.1.1', true );
    wp_set_script_translations( 'swissunihockey-editor', 'swissunihockey' );
    register_block_type( __DIR__ . '/blocks', array( 'render_callback' => 'swissunihockey_render_block' ) );
} );

function swissunihockey_render_block( $attributes ) {
    $atts = isset( $attributes['values'] ) && is_array( $attributes['values'] ) ? $attributes['values'] : array();
    $atts['component'] = $attributes['component'] ?? '';
    return swissunihockey_render_component( $atts );
}


/* ---------- Theme Compatibility ---------- */

function swissunihockey_allow_blocks( $allowed, $context = null ) {

    $settings = swissunihockey_get_settings();

    if ( empty( $settings['compatibility'] ) ) {
        return $allowed;
    }

    if ( is_array( $allowed ) ) {
        return array_values(
            array_unique(
                array_merge(
                    $allowed,
                    array(
                        'swissunihockey/web-components',
                        'core/shortcode',
                    )
                )
            )
        );
    }

    return $allowed;
}

// Modern WordPress block allowlist.
add_filter(
    'allowed_block_types_all',
    'swissunihockey_allow_blocks',
    PHP_INT_MAX,
    2
);

// Legacy WordPress block allowlist.
add_filter(
    'allowed_block_types',
    'swissunihockey_allow_blocks',
    PHP_INT_MAX,
    2
);

// Client-side compatibility for custom themes.
add_action( 'enqueue_block_editor_assets', function () {

    $settings = swissunihockey_get_settings();

    if ( empty( $settings['compatibility'] ) ) {
        return;
    }

    wp_enqueue_script(
        'swissunihockey-block-compatibility',
        plugins_url( 'blocks/compatibility.js', __FILE__ ),
        array(
            'wp-data',
            'wp-dom-ready',
            'wp-block-editor',
            'swissunihockey-editor',
        ),
        '1.1.1',
        true
    );

} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( 'settings_page_swissunihockey' !== $hook ) { return; }
    wp_enqueue_script( 'swissunihockey-generator', plugins_url( 'blocks/generator.js', __FILE__ ), array(), '1.1.1', true );
} );

function swissunihockey_render_generator() {
    ?>
    <hr><h2>Shortcode-Generator</h2>
    <p>Komponente auswählen, Attribute eingeben und den Shortcode kopieren.</p>
    <div id="swissunihockey-generator" data-components="<?php echo esc_attr( wp_json_encode( swissunihockey_block_config() ) ); ?>">
        <p><label for="swissunihockey-component">Web Component</label><br><select id="swissunihockey-component"></select></p>
        <div id="swissunihockey-fields"></div>
        <p><label for="swissunihockey-output">Shortcode</label><br><textarea id="swissunihockey-output" class="large-text code" rows="3" readonly></textarea></p>
        <button type="button" class="button" id="swissunihockey-copy">Shortcode kopieren</button> <span id="swissunihockey-copy-status" role="status"></span>
    </div>
    <?php
}
