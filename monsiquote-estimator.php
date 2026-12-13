<?php
/**
 * Plugin Name:       MonsiQuote Estimator
 * Plugin URI:        https://monsiquote.com/
 * Description:       Embed a contractor price-range quote calculator from MonsiQuote on any WordPress page or post via shortcode or Gutenberg block.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Raian Mehrak Noor
 * Author URI:        https://monsiquote.com/about/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       monsiquote-estimator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MONSIQUOTE_ESTIMATOR_VERSION', '1.0.0' );
define( 'MONSIQUOTE_ESTIMATOR_OPTION', 'monsiquote_estimator_settings' );

/**
 * Validate and sanitize a MonsiQuote embed URL.
 * Only permits HTTPS URLs hosted on monsiquote.com/embed/.
 *
 * @param string $raw Raw URL input.
 * @return string Sanitized embed URL or empty string.
 */
function monsiquote_sanitize_embed_url( $raw ) {
	$url = trim( (string) $raw );
	if ( '' === $url ) {
		return '';
	}
	$clean = esc_url_raw( $url, array( 'https' ) );
	if ( '' === $clean ) {
		return '';
	}
	$parts = wp_parse_url( $clean );
	if ( empty( $parts['host'] ) || 'monsiquote.com' !== strtolower( $parts['host'] ) ) {
		return '';
	}
	$path = isset( $parts['path'] ) ? $parts['path'] : '';
	if ( 0 !== strpos( $path, '/embed/' ) ) {
		return '';
	}
	return $clean;
}

/**
 * Sanitize plugin settings array.
 *
 * @param array $input Raw settings.
 * @return array Sanitized settings.
 */
function monsiquote_sanitize_settings( $input ) {
	$input  = is_array( $input ) ? $input : array();
	$height = isset( $input['default_height'] ) ? absint( $input['default_height'] ) : 720;
	if ( $height < 360 || $height > 2400 ) {
		$height = 720;
	}
	$title = isset( $input['default_title'] ) ? sanitize_text_field( $input['default_title'] ) : 'Price range estimator';
	if ( '' === $title ) {
		$title = 'Price range estimator';
	}
	return array(
		'embed_url'      => monsiquote_sanitize_embed_url( isset( $input['embed_url'] ) ? $input['embed_url'] : '' ),
		'default_height' => $height,
		'default_title'  => $title,
	);
}

/**
 * Retrieve saved settings with defaults.
 *
 * @return array
 */
function monsiquote_get_settings() {
	$saved = get_option( MONSIQUOTE_ESTIMATOR_OPTION, array() );
	return wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		array(
			'embed_url'      => '',
			'default_height' => 720,
			'default_title'  => 'Price range estimator',
		)
	);
}

/**
 * Register settings page under Settings -> MonsiQuote.
 */
function monsiquote_register_settings_page() {
	add_options_page(
		__( 'MonsiQuote Estimator', 'monsiquote-estimator' ),
		__( 'MonsiQuote', 'monsiquote-estimator' ),
		'manage_options',
		'monsiquote-estimator',
		'monsiquote_render_settings_page'
	);
}
add_action( 'admin_menu', 'monsiquote_register_settings_page' );

/**
 * Register plugin settings.
 */
function monsiquote_register_settings() {
	register_setting(
		'monsiquote_estimator_group',
		MONSIQUOTE_ESTIMATOR_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'monsiquote_sanitize_settings',
			'default'           => array(
				'embed_url'      => '',
				'default_height' => 720,
				'default_title'  => 'Price range estimator',
			),
		)
	);
}
add_action( 'admin_init', 'monsiquote_register_settings' );

/**
 * Render the admin settings page.
 */
function monsiquote_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = monsiquote_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MonsiQuote Estimator', 'monsiquote-estimator' ); ?></h1>
		<p>
			<?php esc_html_e( 'Build your contractor price-range calculator with your own material and labor rates, then paste its MonsiQuote embed URL below.', 'monsiquote-estimator' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="https://monsiquote.com/builder/" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Open free estimator builder', 'monsiquote-estimator' ); ?>
			</a>
			<a class="button" href="https://monsiquote.com/pricing/" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Compare Free and Pro plans', 'monsiquote-estimator' ); ?>
			</a>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'monsiquote_estimator_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="monsiquote_embed_url"><?php esc_html_e( 'Default embed URL', 'monsiquote-estimator' ); ?></label>
					</th>
					<td>
						<input
							name="<?php echo esc_attr( MONSIQUOTE_ESTIMATOR_OPTION ); ?>[embed_url]"
							id="monsiquote_embed_url"
							type="url"
							class="large-text code"
							placeholder="https://monsiquote.com/embed/v2/#..."
							value="<?php echo esc_attr( $opts['embed_url'] ); ?>"
						/>
						<p class="description">
							<?php esc_html_e( 'Copy the embed URL from step 5 of the MonsiQuote builder. Must begin with https://monsiquote.com/embed/.', 'monsiquote-estimator' ); ?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="monsiquote_default_height"><?php esc_html_e( 'Initial height (px)', 'monsiquote-estimator' ); ?></label>
					</th>
					<td>
						<input
							name="<?php echo esc_attr( MONSIQUOTE_ESTIMATOR_OPTION ); ?>[default_height]"
							id="monsiquote_default_height"
							type="number"
							min="360"
							max="2400"
							step="10"
							value="<?php echo esc_attr( (string) $opts['default_height'] ); ?>"
						/>
						<p class="description">
							<?php esc_html_e( 'Starting iframe height before auto-resize adjusts to your calculator.', 'monsiquote-estimator' ); ?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="monsiquote_default_title"><?php esc_html_e( 'Accessible iframe title', 'monsiquote-estimator' ); ?></label>
					</th>
					<td>
						<input
							name="<?php echo esc_attr( MONSIQUOTE_ESTIMATOR_OPTION ); ?>[default_title]"
							id="monsiquote_default_title"
							type="text"
							class="regular-text"
							value="<?php echo esc_attr( $opts['default_title'] ); ?>"
						/>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<hr />
		<h2><?php esc_html_e( 'How to place your calculator on a page', 'monsiquote-estimator' ); ?></h2>
		<p><?php esc_html_e( 'Add the MonsiQuote Estimator block in the block editor, or paste this shortcode into any page or post:', 'monsiquote-estimator' ); ?></p>
		<pre><code>[monsiquote]</code></pre>
		<p><?php esc_html_e( 'To embed a specific calculator on one page without changing your default:', 'monsiquote-estimator' ); ?></p>
		<pre><code>[monsiquote url="https://monsiquote.com/embed/epoxy/" height="720" title="Garage floor price estimator"]</code></pre>
	</div>
	<?php
}

/**
 * Enqueue lightweight auto-resize listener only when an estimator renders on the page.
 */
function monsiquote_enqueue_resize_script() {
	wp_register_script(
		'monsiquote-resize',
		plugins_url( 'assets/js/resize.js', __FILE__ ),
		array(),
		MONSIQUOTE_ESTIMATOR_VERSION,
		true
	);
	wp_enqueue_script( 'monsiquote-resize' );
}

/**
 * Shared renderer for both the shortcode and the Gutenberg block.
 *
 * @param array $atts Attributes (url, height, title).
 * @return string HTML output.
 */
function monsiquote_render_embed( $atts ) {
	$opts   = monsiquote_get_settings();
	$atts   = is_array( $atts ) ? $atts : array();
	$url    = ! empty( $atts['url'] ) ? monsiquote_sanitize_embed_url( $atts['url'] ) : $opts['embed_url'];
	$height = isset( $atts['height'] ) && absint( $atts['height'] ) >= 360 ? absint( $atts['height'] ) : (int) $opts['default_height'];
	$title  = ! empty( $atts['title'] ) ? sanitize_text_field( $atts['title'] ) : $opts['default_title'];

	if ( '' === $url ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<p class="monsiquote-notice">' . esc_html__( 'MonsiQuote Estimator: set your embed URL under Settings > MonsiQuote or pass url="https://monsiquote.com/embed/..." in the shortcode.', 'monsiquote-estimator' ) . '</p>';
		}
		return '';
	}

	monsiquote_enqueue_resize_script();

	return sprintf(
		'<div class="monsiquote-embed-wrap"><iframe class="monsiquote-iframe" src="%1$s" title="%2$s" width="100%%" height="%3$d" loading="lazy" style="border:0;width:100%%;max-width:100%%;display:block;"></iframe></div>',
		esc_url( $url ),
		esc_attr( $title ),
		min( 2400, max( 360, $height ) )
	);
}

/**
 * Shortcode handler: [monsiquote url="..." height="720" title="..."]
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function monsiquote_shortcode_handler( $atts ) {
	$atts = shortcode_atts(
		array(
			'url'    => '',
			'height' => '',
			'title'  => '',
		),
		$atts,
		'monsiquote'
	);
	return monsiquote_render_embed( $atts );
}
add_shortcode( 'monsiquote', 'monsiquote_shortcode_handler' );

/**
 * Register the Gutenberg block (zero build tooling required).
 */
function monsiquote_register_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	wp_register_script(
		'monsiquote-block-editor',
		plugins_url( 'assets/js/block.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
		MONSIQUOTE_ESTIMATOR_VERSION,
		true
	);
	register_block_type(
		'monsiquote/estimator',
		array(
			'editor_script'   => 'monsiquote-block-editor',
			'render_callback' => 'monsiquote_render_embed',
			'attributes'      => array(
				'url'    => array(
					'type'    => 'string',
					'default' => '',
				),
				'height' => array(
					'type'    => 'number',
					'default' => 720,
				),
				'title'  => array(
					'type'    => 'string',
					'default' => 'Price range estimator',
				),
			),
		)
	);
}
add_action( 'init', 'monsiquote_register_block' );
