<?php
/**
 * Search in the timeline, by the words a person sees there.
 *
 * The journal stores machine names, IDs and values. So each word is looked
 * up in three places: the wording of every kind of change (in the reader's
 * language), the titles of products, pages, bars and coupons, and the saved
 * details, such as a price or a plugin name.
 *
 * @package Sitekeel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Object types of the journal that are posts.
 *
 * @return array<string, string> Post type => object type.
 */
function skeel_post_object_types() {
	return array(
		'product'     => 'product',
		'page'        => 'page',
		'hrld_bar'    => 'bar',
		'shop_coupon' => 'coupon',
	);
}

/**
 * @return array<string, string> Object type => label, for the filter.
 */
function skeel_object_type_labels() {
	return array(
		'product'         => __( 'Products', 'sitekeel' ),
		'page'            => __( 'Pages', 'sitekeel' ),
		'bar'             => __( 'Heralda bars', 'sitekeel' ),
		'coupon'          => __( 'Coupons', 'sitekeel' ),
		'menu'            => __( 'Menus', 'sitekeel' ),
		'user'            => __( 'Users', 'sitekeel' ),
		'gateway'         => __( 'Payment methods', 'sitekeel' ),
		'shipping_zone'   => __( 'Shipping zones', 'sitekeel' ),
		'shipping_method' => __( 'Shipping methods', 'sitekeel' ),
		'tax_rate'        => __( 'Tax rates', 'sitekeel' ),
		'site'            => __( 'Whole site', 'sitekeel' ),
	);
}

/**
 * @param string $search What was typed.
 * @return array[] For cljournal_query()'s 'search'.
 */
function skeel_search_words( $search ) {
	$words = preg_split( '/\s+/u', trim( (string) $search ), -1, PREG_SPLIT_NO_EMPTY );
	$words = array_slice( $words ? $words : array(), 0, 6 );
	if ( ! $words ) {
		return array();
	}

	// The wording of each kind of change, without the parts that vary.
	$wording = array();
	foreach ( function_exists( 'cljournal_event_types' ) ? cljournal_event_types() : array() as $type ) {
		$pair             = $type['source'] . '/' . $type['event'];
		$wording[ $pair ] = $type['source'] . ' ' . skeel_describe_event(
			$type + array(
				'object_id' => 0,
				'data'      => array(),
			)
		);
	}

	$out = array();
	foreach ( $words as $word ) {
		$events = array();
		foreach ( $wording as $pair => $text ) {
			if ( false !== mb_stripos( $text, $word ) ) {
				$events[] = $pair;
			}
		}
		$out[] = array(
			'text'    => $word,
			'events'  => $events,
			'objects' => skeel_objects_titled( $word ),
		);
	}
	return $out;
}

/**
 * @param string $word Part of a title.
 * @return array<string, int[]> Object type => post IDs, newest 200 in all.
 */
function skeel_objects_titled( $word ) {
	global $wpdb;
	$types = skeel_post_object_types();
	$in    = implode( ', ', array_fill( 0, count( $types ), '%s' ) );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- IN list of %s placeholders; one lookup per search.
	$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_type FROM {$wpdb->posts} WHERE post_type IN ($in) AND post_title LIKE %s ORDER BY ID DESC LIMIT 200", array_merge( array_keys( $types ), array( '%' . $wpdb->esc_like( $word ) . '%' ) ) ) );
	$out  = array();
	foreach ( $rows as $row ) {
		$out[ $types[ $row->post_type ] ][] = (int) $row->ID;
	}
	return $out;
}
