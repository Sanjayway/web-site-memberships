<?php
/**
 * Reskin of the contact section (Dec 2026 Figma): moves the Home page's contact copy to the
 * new design's wording, once, after a deploy. A field is only changed while it still holds
 * the seeded text or is empty, so anything an editor wrote is kept.
 * Undo: edit the Home page's Contact fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_reskin_contact_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page set - nothing to do' ), 'failed' => false );
	}

	// key => array( seeded text it may replace, new text ).
	$plan = array(
		'wa_contact_heading'      => array( 'Let us talk growth', 'Let’s Talk Growth' ),
		'wa_contact_body'         => array( 'We’ll contact you within 1 business day to discuss your program and how it fits your book of business.', 'We’ll connect within 24 hours to explore how Way can drive more revenue for your business.' ),
		'wa_contact_points_intro' => array( '', 'Simply fill out the form and connect with our team to:' ),
		'wa_contact_email_label'  => array( '', 'Email' ),
		'wa_contact_phone_label'  => array( '', 'Phone' ),
		'wa_form_heading'         => array( 'Get in touch', 'Add roadside value to every policy.' ),
		'wa_form_intro'           => array( '', 'Tell us about your business. Our insurance partnerships team will reply for an introduction.' ),
		'wa_form_cta'             => array( 'Book a demo', 'Get in Touch' ),
		'wa_form_footnote'        => array( 'We reply within 1 business day - no spam', 'By submitting this contact form, you consent to Way processing your personal data to respond to your inquiry.' ),
	);

	$lines = array();
	foreach ( $plan as $key => list( $seeded, $new ) ) {
		$current = (string) get_post_meta( $home, $key, true );
		if ( '' !== $current && $seeded !== $current ) {
			$lines[] = "kept $key (edited)";
			continue;
		}
		if ( ! $dry_run ) {
			update_post_meta( $home, $key, $new );
		}
		$lines[] = ( $dry_run ? 'would set ' : 'set ' ) . $key;
	}
	return array( 'lines' => $lines, 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_contact', 'reskin contact', 'wa_reskin_contact_update' );
	},
	20
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage reskin-contact',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_reskin_contact_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				update_option( 'wa_reskin_contact', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Move the contact section copy to the reskin wording where it is still seeded. --dry-run only reports.' )
	);
}
