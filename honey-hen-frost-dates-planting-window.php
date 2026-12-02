<?php
/**
 * Plugin Name:       Honey Hen Frost Dates & Planting Window
 * Description:       Lets visitors enter a US ZIP code to see their USDA hardiness zone, average last and first frost dates, a frost countdown and what to plant this week. No accounts, no external services, and ZIP codes never leave the visitor's browser.
 * Version:           1.0.0
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * Author:            Honey Hen Homestead
 * Author URI:        https://honeyhenhomestead.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       honey-hen-frost-dates-planting-window
 *
 * @package FrostDatesPlantingWindow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FDPW_VERSION', '1.0.0' );
define( 'FDPW_FILE', __FILE__ );
define( 'FDPW_DIR', plugin_dir_path( __FILE__ ) );
define( 'FDPW_URL', plugin_dir_url( __FILE__ ) );
define( 'FDPW_OPTION', 'fdpw_settings' );
define( 'FDPW_FULL_TOOL_URL', 'https://honeyhenhomestead.com/vegetable-planting-date-calculator/' );

/**
 * USDA hardiness zones known to the plugin, in order.
 *
 * @return string[]
 */
function fdpw_zone_list() {
	$zones = array();
	for ( $n = 1; $n <= 13; $n++ ) {
		$zones[] = $n . 'a';
		$zones[] = $n . 'b';
	}
	return $zones;
}

/**
 * Plugin settings merged with defaults.
 *
 * @return array{show_credit:bool,default_zone:string}
 */
function fdpw_get_settings() {
	$saved = get_option( FDPW_OPTION, array() );
	$saved = is_array( $saved ) ? $saved : array();
	return array(
		'show_credit'  => ! empty( $saved['show_credit'] ),
		'default_zone' => isset( $saved['default_zone'] ) && in_array( $saved['default_zone'], fdpw_zone_list(), true ) ? $saved['default_zone'] : '',
	);
}

/**
 * Register scripts, styles, the shortcode and the block.
 */
function fdpw_init() {
	wp_register_script( 'fdpw-data', FDPW_URL . 'assets/fdpw-data.js', array(), FDPW_VERSION, true );
	wp_register_script( 'fdpw-frontend', FDPW_URL . 'assets/fdpw.js', array( 'fdpw-data' ), FDPW_VERSION, true );
	wp_register_style( 'fdpw-style', FDPW_URL . 'assets/fdpw.css', array(), FDPW_VERSION );

	add_shortcode( 'fdpw_frost_dates', 'fdpw_shortcode' );

	register_block_type(
		FDPW_DIR . 'blocks/frost-dates',
		array(
			'render_callback' => 'fdpw_render_block',
		)
	);
}
add_action( 'init', 'fdpw_init' );

/**
 * Text used by the front-end script (translatable).
 *
 * @return array<string,string>
 */
function fdpw_script_strings() {
	return array(
		'enterZip'      => __( 'Enter a 5-digit US ZIP code, or choose your zone from the list.', 'honey-hen-frost-dates-planting-window' ),
		'zipNotFound'   => __( 'We could not match that ZIP code to a zone. Please choose your zone from the list.', 'honey-hen-frost-dates-planting-window' ),
		/* translators: %s: USDA hardiness zone, e.g. 7b. */
		'yourZone'      => __( 'Your zone: %s', 'honey-hen-frost-dates-planting-window' ),
		'fromZip'       => __( 'estimated from your ZIP code', 'honey-hen-frost-dates-planting-window' ),
		'lastFrost'     => __( 'Average last spring frost', 'honey-hen-frost-dates-planting-window' ),
		'firstFrost'    => __( 'Average first fall frost', 'honey-hen-frost-dates-planting-window' ),
		'season'        => __( 'Frost-free days', 'honey-hen-frost-dates-planting-window' ),
		/* translators: %d: number of days. */
		'daysToLast'    => __( '%d days until your average last frost', 'honey-hen-frost-dates-planting-window' ),
		/* translators: %d: number of days. */
		'daysToFirst'   => __( '%d days until your average first fall frost', 'honey-hen-frost-dates-planting-window' ),
		'today'         => __( 'Your average frost date is today', 'honey-hen-frost-dates-planting-window' ),
		/* translators: %s: USDA hardiness zone, e.g. 11a. */
		'frostFree'     => __( 'Frost is rare in zone %s, so there is no spring or fall frost date to plan around. Cool-season crops do best in your cooler months.', 'honey-hen-frost-dates-planting-window' ),
		'nowTitle'      => __( 'What to plant now', 'honey-hen-frost-dates-planting-window' ),
		'soonTitle'     => __( 'Coming up in the next 3 weeks', 'honey-hen-frost-dates-planting-window' ),
		'nothingNow'    => __( 'Nothing on our short list is due right now. Check back soon.', 'honey-hen-frost-dates-planting-window' ),
		/* translators: %s: a date, e.g. April 12. */
		'until'         => __( 'until %s', 'honey-hen-frost-dates-planting-window' ),
		/* translators: %s: a date, e.g. April 12. */
		'from'          => __( 'from %s', 'honey-hen-frost-dates-planting-window' ),
		'start'         => __( 'Start indoors', 'honey-hen-frost-dates-planting-window' ),
		'sow'           => __( 'Sow outdoors', 'honey-hen-frost-dates-planting-window' ),
		'plant'         => __( 'Plant outdoors', 'honey-hen-frost-dates-planting-window' ),
		'transplant'    => __( 'Transplant outdoors', 'honey-hen-frost-dates-planting-window' ),
	);
}

/**
 * Shortcode handler: [fdpw_frost_dates title="" zone="" tasks="yes"].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function fdpw_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'title' => '',
			'zone'  => '',
			'tasks' => 'yes',
		),
		$atts,
		'fdpw_frost_dates'
	);
	return fdpw_render(
		array(
			'title'     => $atts['title'],
			'zone'      => $atts['zone'],
			'showTasks' => ! in_array( strtolower( (string) $atts['tasks'] ), array( 'no', 'false', '0', 'off' ), true ),
		)
	);
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function fdpw_render_block( $attributes ) {
	$html = fdpw_render( is_array( $attributes ) ? $attributes : array() );
	return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
}

/**
 * Build the widget markup and load its assets.
 *
 * @param array $args title, zone, showTasks.
 * @return string
 */
function fdpw_render( $args ) {
	static $instance = 0;
	$instance++;

	$settings   = fdpw_get_settings();
	$zones      = fdpw_zone_list();
	$fixed_zone = isset( $args['zone'] ) && in_array( $args['zone'], $zones, true ) ? $args['zone'] : '';
	$title      = isset( $args['title'] ) ? (string) $args['title'] : '';
	$show_tasks = ! isset( $args['showTasks'] ) || (bool) $args['showTasks'];
	$start_zone = $fixed_zone ? $fixed_zone : $settings['default_zone'];
	$id         = 'fdpw-' . $instance;

	wp_enqueue_style( 'fdpw-style' );
	wp_enqueue_script( 'fdpw-frontend' );
	if ( 1 === $instance ) {
		wp_add_inline_script( 'fdpw-frontend', 'window.FDPW_I18N = ' . wp_json_encode( fdpw_script_strings() ) . ';', 'before' );
	}

	ob_start();
	?>
	<div class="fdpw" id="<?php echo esc_attr( $id ); ?>" data-zone="<?php echo esc_attr( $start_zone ); ?>" data-tasks="<?php echo $show_tasks ? '1' : '0'; ?>">
		<?php if ( '' !== $title ) : ?>
			<h3 class="fdpw-title"><?php echo esc_html( $title ); ?></h3>
		<?php endif; ?>

		<?php if ( '' === $fixed_zone ) : ?>
			<form class="fdpw-form" novalidate>
				<div class="fdpw-field">
					<label for="<?php echo esc_attr( $id ); ?>-zip"><?php esc_html_e( 'US ZIP code', 'honey-hen-frost-dates-planting-window' ); ?></label>
					<input type="text" id="<?php echo esc_attr( $id ); ?>-zip" class="fdpw-zip" inputmode="numeric" maxlength="5" autocomplete="postal-code" placeholder="<?php esc_attr_e( 'e.g. 23434', 'honey-hen-frost-dates-planting-window' ); ?>">
				</div>
				<div class="fdpw-field">
					<label for="<?php echo esc_attr( $id ); ?>-zone"><?php esc_html_e( 'Or choose your zone', 'honey-hen-frost-dates-planting-window' ); ?></label>
					<select id="<?php echo esc_attr( $id ); ?>-zone" class="fdpw-zone">
						<option value=""><?php esc_html_e( 'Choose a zone', 'honey-hen-frost-dates-planting-window' ); ?></option>
						<?php foreach ( $zones as $zone ) : ?>
							<option value="<?php echo esc_attr( $zone ); ?>" <?php selected( $start_zone, $zone ); ?>>
								<?php
								/* translators: %s: USDA hardiness zone, e.g. 7b. */
								echo esc_html( sprintf( __( 'Zone %s', 'honey-hen-frost-dates-planting-window' ), $zone ) );
								?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<button type="submit" class="fdpw-button"><?php esc_html_e( 'Show my frost dates', 'honey-hen-frost-dates-planting-window' ); ?></button>
			</form>
		<?php endif; ?>

		<div class="fdpw-result" aria-live="polite"></div>

		<noscript><p class="fdpw-note"><?php esc_html_e( 'Please turn on JavaScript to look up your frost dates.', 'honey-hen-frost-dates-planting-window' ); ?></p></noscript>

		<p class="fdpw-note">
			<?php esc_html_e( 'Dates are typical averages for each USDA hardiness zone, and the ZIP lookup is approximate. A frost can still happen after the average date, so watch your local forecast before planting tender crops.', 'honey-hen-frost-dates-planting-window' ); ?>
		</p>

		<?php if ( $settings['show_credit'] ) : ?>
			<p class="fdpw-credit">
				<a href="<?php echo esc_url( add_query_arg( 'utm_source', 'fdpw-plugin', FDPW_FULL_TOOL_URL ) ); ?>">
					<?php esc_html_e( 'Get a full planting schedule for 40+ vegetables at Honey Hen Homestead', 'honey-hen-frost-dates-planting-window' ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/*
 * Settings page: Settings > Frost Dates.
 */

/**
 * Add the settings page.
 */
function fdpw_admin_menu() {
	add_options_page(
		__( 'Honey Hen Frost Dates & Planting Window', 'honey-hen-frost-dates-planting-window' ),
		__( 'Frost Dates', 'honey-hen-frost-dates-planting-window' ),
		'manage_options',
		'honey-hen-frost-dates-planting-window',
		'fdpw_settings_page'
	);
}
add_action( 'admin_menu', 'fdpw_admin_menu' );

/**
 * Register the setting.
 */
function fdpw_register_settings() {
	register_setting(
		'fdpw_settings_group',
		FDPW_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'fdpw_sanitize_settings',
			'default'           => array(
				'show_credit'  => false,
				'default_zone' => '',
			),
		)
	);
}
add_action( 'admin_init', 'fdpw_register_settings' );

/**
 * Sanitize settings input.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function fdpw_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$zone  = isset( $input['default_zone'] ) ? sanitize_text_field( wp_unslash( $input['default_zone'] ) ) : '';
	return array(
		'show_credit'  => ! empty( $input['show_credit'] ),
		'default_zone' => in_array( $zone, fdpw_zone_list(), true ) ? $zone : '',
	);
}

/**
 * Settings page output.
 */
function fdpw_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = fdpw_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Honey Hen Frost Dates & Planting Window', 'honey-hen-frost-dates-planting-window' ); ?></h1>

		<h2><?php esc_html_e( 'How to add it to a page', 'honey-hen-frost-dates-planting-window' ); ?></h2>
		<p><?php esc_html_e( 'In the block editor, add the "Honey Hen Frost Dates & Planting Window" block. Anywhere else, use the shortcode:', 'honey-hen-frost-dates-planting-window' ); ?></p>
		<p><code>[fdpw_frost_dates]</code></p>
		<p><?php esc_html_e( 'Options:', 'honey-hen-frost-dates-planting-window' ); ?></p>
		<ul style="list-style:disc;margin-left:20px">
			<li><code>title="Your frost dates"</code> &ndash; <?php esc_html_e( 'a heading above the tool.', 'honey-hen-frost-dates-planting-window' ); ?></li>
			<li><code>zone="7b"</code> &ndash; <?php esc_html_e( 'always show one zone (hides the ZIP box). Handy for a local garden club or nursery.', 'honey-hen-frost-dates-planting-window' ); ?></li>
			<li><code>tasks="no"</code> &ndash; <?php esc_html_e( 'hide the "what to plant now" list.', 'honey-hen-frost-dates-planting-window' ); ?></li>
		</ul>

		<form method="post" action="options.php">
			<?php settings_fields( 'fdpw_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="fdpw-default-zone"><?php esc_html_e( 'Default zone', 'honey-hen-frost-dates-planting-window' ); ?></label></th>
					<td>
						<select id="fdpw-default-zone" name="<?php echo esc_attr( FDPW_OPTION ); ?>[default_zone]">
							<option value=""><?php esc_html_e( 'None (visitors enter their own ZIP code)', 'honey-hen-frost-dates-planting-window' ); ?></option>
							<?php foreach ( fdpw_zone_list() as $zone ) : ?>
								<option value="<?php echo esc_attr( $zone ); ?>" <?php selected( $settings['default_zone'], $zone ); ?>><?php echo esc_html( $zone ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'Pre-selects a zone so your local dates show as soon as the page loads. Visitors can still change it.', 'honey-hen-frost-dates-planting-window' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Credit link', 'honey-hen-frost-dates-planting-window' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( FDPW_OPTION ); ?>[show_credit]" value="1" <?php checked( $settings['show_credit'] ); ?>>
							<?php esc_html_e( 'Show a link under the tool to the full 40+ vegetable planting schedule at Honey Hen Homestead', 'honey-hen-frost-dates-planting-window' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'Off by default. Turning it on helps keep this plugin free and gives your visitors a free next step.', 'honey-hen-frost-dates-planting-window' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<hr>
		<p>
			<?php esc_html_e( 'This plugin is made by Honey Hen Homestead, a working off-grid homestead in Virginia.', 'honey-hen-frost-dates-planting-window' ); ?>
			<a href="<?php echo esc_url( 'https://honeyhenhomestead.com/homestead-calculators/?utm_source=fdpw-admin' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See our other free homestead calculators', 'honey-hen-frost-dates-planting-window' ); ?></a>
		</p>
	</div>
	<?php
}

/**
 * "Settings" link on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function fdpw_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=honey-hen-frost-dates-planting-window' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'honey-hen-frost-dates-planting-window' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'fdpw_action_links' );
