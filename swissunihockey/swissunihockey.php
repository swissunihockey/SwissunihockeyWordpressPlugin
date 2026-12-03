<?php
/**
 * Plugin Name: Swissunihockey Web Components
 * Plugin URI: https://github.com/swissunihockey/SwissunihockeyWordpressPlugin
 * Description: Bindet Spielpläne, Ranglisten, Topscorer und weitere Web Components von swiss unihockey per Shortcode in WordPress ein.
 * Version: 1.1.3
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: swissunihockey
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Author: Markus Schenardi (Schenardi Consulting, Leiter Vereinsbüro)
 */


defined( 'ABSPATH' ) || exit;
require_once plugin_dir_path( __FILE__ ) . 'admin-help.php';
require_once plugin_dir_path( __FILE__ ) . 'block-registration.php';

const SUH_OPTION = 'suh_settings';

function swissunihockey_get_settings() {
	$s = get_option( SUH_OPTION, array() );

	return wp_parse_args(
		is_array( $s ) ? $s : array(),
		array(
			'season' => '',
			'compatibility' => false,
		)
	);
}

function swissunihockey_default_season() {
	$s = swissunihockey_get_settings();
	if ( preg_match( '/^\d{4}$/', $s['season'] ) ) {
		return $s['season'];
	}
	$year = (int) wp_date( 'Y' );
	return (string) ( (int) wp_date( 'n' ) < 7 ? $year - 1 : $year );
}

/* ---------- Settings ---------- */

add_action( 'admin_menu', function () {
	add_options_page(
    	'Swissunihockey',
    	'Swissunihockey',
    	'manage_options',
    	'swissunihockey',
    	'swissunihockey_render_settings'
    );
} );

add_action( 'admin_init', function () {

	register_setting( 'suh_group', SUH_OPTION, array(
		'type' => 'array',

		'sanitize_callback' => function ( $in ) {

			$in = is_array( $in ) ? $in : array();

			$season = isset( $in['season'] )
				&& is_scalar( $in['season'] )
				&& preg_match( '/^\d{4}$/', trim( (string) $in['season'] ) )
				? trim( (string) $in['season'] )
				: '';

			return array(
				'season' => $season,
				'compatibility' => ! empty( $in['compatibility'] ),
			);
		},
	) );

} );


function swissunihockey_render_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$s = swissunihockey_get_settings();

	?>

	<div class="wrap">

		<h1>Swissunihockey Web Components</h1>

		<h2>Einstellungen</h2>

		<form method="post" action="options.php">

			<?php settings_fields( 'suh_group' ); ?>

			<table class="form-table">
				<tr>
					<th>
						<label for="suh_season">
							Standardsaison
						</label>
					</th>

					<td>
						<input
							id="suh_season"
							type="text"
							pattern="\d{4}"
							maxlength="4"
							name="<?php echo esc_attr( SUH_OPTION ); ?>[season]"
							value="<?php echo esc_attr( $s['season'] ); ?>"
						>

						<p class="description">
							Startjahr der Saison.
							Leer = automatisch, Wechsel im Juli.
							Aktuelle Standardsaison:
							<?php echo esc_html( swissunihockey_default_season() ); ?>.
						</p>

					</td>
				</tr>
			<tr>
                    <th scope="row">Theme-Kompatibilität</th>
                    <td><label><input type="checkbox" name="<?php echo esc_attr( SUH_OPTION ); ?>[compatibility]" value="1" <?php checked( ! empty( $s['compatibility'] ) ); ?>> Swissunihockey- und Shortcode-Block zusätzlich erlauben</label>
                    <p class="description">Ergänzt bestehende PHP- und JavaScript-Blocklisten, damit der Swissunihockey- und Shortcode-Block auch bei vielen individuell eingeschränkten Themes verfügbar sind. Bestehende Blöcke bleiben erhalten.</p></td>
                </tr>
            </table>

			<?php submit_button(); ?>

		</form>

		<?php swissunihockey_render_generator(); ?>
        <?php swissunihockey_render_help(); ?>

	</div>

	<?php
}

/* ---------- Assets ---------- */

function swissunihockey_enqueue_assets() {

	$version = '1.1.3';

	wp_enqueue_style(
		'swissunihockey-wc',
		plugin_dir_url( __FILE__ ) . 'assets/swissunihockey-webcomponents.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'swissunihockey-wc',
		plugin_dir_url( __FILE__ ) . 'assets/swissunihockey-webcomponents.js',
		array( 'react', 'react-dom' ),
		$version,
		true
	);
}

/* ---------- Supported Web Components ---------- */

function swissunihockey_supported_components() {
	return array(
		'uniho-club-games' => array(
			'club-id',
			'season',
		),

		'uniho-club-team-games' => array(
			'club-id',
			'season',
			'page-size',
		),

		'uniho-team-games' => array(
			'team-id',
			'season',
			'page-size',
		),

		'uniho-league-games' => array(
			'team-id',
			'game-class',
			'league',
			'season',
			'group',
		),

		'uniho-ranking' => array(
			'team-id',
			'season',
			'league',
			'game-class',
			'group',
			'view',
		),

		'uniho-mobiliar-topscorer' => array(
			'season',
			'club-id',
			'view-type',
		),

		'uniho-teams' => array(
			'team-id',
			'mode',
			'season',
			'club-id',
			'league',
			'game-class',
		),

		'uniho-team' => array(
			'team-id',
		),

		'uniho-team-players' => array(
			'team-id',
		),

		'uniho-team-statistics' => array(
			'team-id',
		),

		'uniho-team-visitors' => array(
			'team-id',
			'season',
			'league',
			'game-class',
		),
	);
}

/* ---------- Shortcodes ---------- */

function swissunihockey_render_component( $atts ) {

	$atts = is_array( $atts ) ? $atts : array();

	$component = isset( $atts['component'] )
		&& is_scalar( $atts['component'] )
		? strtolower( trim( (string) $atts['component'] ) )
		: '';

	$components = swissunihockey_supported_components();

	// Only allow registered Swissunihockey components.
	if ( ! isset( $components[ $component ] ) ) {
		return '';
	}

	$allowed_attributes = $components[ $component ];

	unset( $atts['component'] );

	$normalized_atts = array();

	foreach ( $atts as $key => $value ) {

		if ( ! is_string( $key ) || ! is_scalar( $value ) ) {
			continue;
		}

		// Support both team_id and team-id.
		$key = strtolower( str_replace( '_', '-', $key ) );

		// Only allow attributes supported by this component.
		if ( ! in_array( $key, $allowed_attributes, true ) ) {
			continue;
		}

		$value = trim( (string) $value );

		if ( '' === $value ) {
			continue;
		}

		$normalized_atts[ $key ] = $value;
	}

	// Set default season only for components supporting it.
	if ( in_array( 'season', $allowed_attributes, true ) ) {

		$season = $normalized_atts['season'] ?? '';

		if ( ! preg_match( '/^\d{4}$/', $season ) ) {
			$normalized_atts['season'] = swissunihockey_default_season();
		}
	}

	swissunihockey_enqueue_assets();

	$attrs = '';

	foreach ( $normalized_atts as $key => $value ) {
		$attrs .= ' ' . esc_attr( $key )
			. '="' . esc_attr( $value ) . '"';
	}

	return '<' . $component . $attrs . '></' . $component . '>';

}

add_shortcode( 'swissunihockey', 'swissunihockey_render_component' );
