<?php
/**
 * SmileCare Astra Child Theme functions and definitions.
 *
 * Implements:
 * 1. Child stylesheet enqueueing while preserving Astra Global Styles.
 * 2. Top announcement notice bar via the `wp_body_open` hook.
 * 3. `[clinic_hours]` shortcode for displaying SmileCare Dental Clinic hours.
 *
 * @package SmileCare_Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent Astra stylesheet and child theme stylesheet.
 *
 * @return void
 */
function smilecare_child_enqueue_styles() {
	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		'1.0.0'
	);
}
add_action( 'wp_enqueue_scripts', 'smilecare_child_enqueue_styles', 20 );

/**
 * Render a top clinic announcement bar immediately after the opening <body> tag.
 *
 * Hooked to `wp_body_open` at priority 5 so it appears above the sticky header.
 *
 * @return void
 */
function smilecare_render_top_notice_bar() {
	$contact_url = home_url( '/contact/' );
	?>
	<div class="sc-top-notice-bar" role="region" aria-label="<?php esc_attr_e( 'Clinic Announcement', 'astra-child' ); ?>">
		<div class="sc-top-notice-inner">
			<span class="sc-top-notice-badge"><?php esc_html_e( 'Open Today', 'astra-child' ); ?></span>
			<span><?php esc_html_e( 'SmileCare Dental Clinic • Mon–Sat: 9:00 AM – 7:30 PM (IST) • Same-Day Emergency Care', 'astra-child' ); ?></span>
			<a class="sc-top-notice-link" href="<?php echo esc_url( $contact_url ); ?>">
				<?php esc_html_e( 'Book Appointment →', 'astra-child' ); ?>
			</a>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'smilecare_render_top_notice_bar', 5 );

/**
 * Shortcode handler for `[clinic_hours]`.
 *
 * Outputs a structured, responsive clinic hours schedule card.
 * Usage: `[clinic_hours title="Clinic Opening Hours"]`
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string Rendered HTML markup.
 */
function smilecare_clinic_hours_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title' => __( 'Clinic Opening Hours (IST)', 'astra-child' ),
		),
		$atts,
		'clinic_hours'
	);

	$schedule = array(
		array(
			'day'  => __( 'Monday – Friday', 'astra-child' ),
			'time' => __( '9:00 AM – 7:30 PM', 'astra-child' ),
		),
		array(
			'day'  => __( 'Saturday', 'astra-child' ),
			'time' => __( '9:00 AM – 6:00 PM', 'astra-child' ),
		),
		array(
			'day'  => __( 'Sunday', 'astra-child' ),
			'time' => __( 'Emergency Care Only (On Call)', 'astra-child' ),
		),
	);

	ob_start();
	?>
	<div class="sc-clinic-hours-card">
		<h3 class="sc-clinic-hours-title"><?php echo esc_html( $atts['title'] ); ?></h3>
		<ul class="sc-clinic-hours-list">
			<?php foreach ( $schedule as $slot ) : ?>
				<li class="sc-clinic-hours-row">
					<span class="sc-clinic-hours-day"><?php echo esc_html( $slot['day'] ); ?></span>
					<span class="sc-clinic-hours-time"><?php echo esc_html( $slot['time'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'clinic_hours', 'smilecare_clinic_hours_shortcode' );
