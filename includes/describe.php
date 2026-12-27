<?php
/**
 * Human-readable text for journal events.
 *
 * Lives in the plugin rather than in the shared journal library because
 * translations need this plugin's own text domain.
 *
 * @package Sitekeel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param array $row Journal row from cljournal_query().
 * @return string Plain text, not escaped.
 */
function skeel_describe_event( array $row ) {
	$data  = isset( $row['data'] ) && is_array( $row['data'] ) ? $row['data'] : array();
	$get   = static function ( $key ) use ( $data ) {
		return isset( $data[ $key ] ) && is_scalar( $data[ $key ] ) ? (string) $data[ $key ] : '';
	};
	$title = $get( 'title' );
	// These objects are not posts, so a post title looked up by their ID would be someone else's.
	$not_posts = array( 'user', 'menu', 'shipping_zone', 'shipping_method', 'tax_rate', 'gateway', 'site' );
	if ( '' === $title && ! empty( $row['object_id'] ) && ! in_array( $row['object_type'], $not_posts, true ) ) {
		$title = get_the_title( (int) $row['object_id'] );
	}
	if ( '' === $title && ! empty( $row['object_id'] ) ) {
		$title = '#' . (int) $row['object_id'];
	}
	$user  = '#' . ( isset( $row['object_id'] ) ? (int) $row['object_id'] : 0 );
	$onoff = 'on' === $get( 'after' );

	switch ( $row['source'] . '/' . $row['event'] ) {
		case 'wordpress/plugin_activated':
			/* translators: %s: plugin file. */
			return sprintf( __( 'Plugin activated: %s', 'sitekeel' ), $get( 'plugin' ) );
		case 'wordpress/plugin_deactivated':
			/* translators: %s: plugin file. */
			return sprintf( __( 'Plugin deactivated: %s', 'sitekeel' ), $get( 'plugin' ) );
		case 'wordpress/plugin_updated':
			/* translators: %s: plugin file. */
			return sprintf( __( 'Plugin updated: %s', 'sitekeel' ), $get( 'item' ) );
		case 'wordpress/theme_updated':
			/* translators: %s: theme slug. */
			return sprintf( __( 'Theme updated: %s', 'sitekeel' ), $get( 'item' ) );
		case 'wordpress/theme_switched':
			/* translators: 1: old theme, 2: new theme. */
			return sprintf( __( 'Theme switched from "%1$s" to "%2$s"', 'sitekeel' ), $get( 'before' ), $get( 'after' ) );
		case 'wordpress/core_updated':
			/* translators: %s: WordPress version. */
			return sprintf( __( 'WordPress updated to %s', 'sitekeel' ), $get( 'after' ) );
		case 'wordpress/page_published':
			/* translators: %s: page title. */
			return sprintf( __( 'Page published: "%s"', 'sitekeel' ), $title );
		case 'wordpress/page_unpublished':
			/* translators: %s: page title. */
			return sprintf( __( 'Page taken offline: "%s"', 'sitekeel' ), $title );
		case 'wordpress/permalinks_changed':
			/* translators: 1: old permalink structure, 2: new permalink structure. */
			return sprintf( __( 'Permalink structure changed: %1$s → %2$s', 'sitekeel' ), skeel_or_dash( $get( 'before' ) ), skeel_or_dash( $get( 'after' ) ) );
		case 'wordpress/site_url_changed':
			/* translators: 1: old address, 2: new address. */
			return 'home' === $get( 'field' ) ? sprintf( __( 'Site address changed: %1$s → %2$s', 'sitekeel' ), $get( 'before' ), $get( 'after' ) ) : sprintf( __( 'WordPress address changed: %1$s → %2$s', 'sitekeel' ), $get( 'before' ), $get( 'after' ) );
		case 'wordpress/registration_changed':
			return $onoff ? __( 'Anyone can now register an account', 'sitekeel' ) : __( 'Account registration closed', 'sitekeel' );
		case 'wordpress/default_role_changed':
			/* translators: 1: old role, 2: new role. */
			return sprintf( __( 'Default role for new users changed: %1$s → %2$s', 'sitekeel' ), skeel_or_dash( $get( 'before' ) ), skeel_or_dash( $get( 'after' ) ) );
		case 'wordpress/admin_added':
			/* translators: %s: user ID like #12. */
			return sprintf( __( 'New administrator: user %s', 'sitekeel' ), $user );
		case 'wordpress/user_role_changed':
			/* translators: 1: user ID like #12, 2: old roles, 3: new role. */
			return sprintf( __( 'Role of user %1$s changed: %2$s → %3$s', 'sitekeel' ), $user, skeel_or_dash( $get( 'before' ) ), skeel_or_dash( $get( 'after' ) ) );
		case 'wordpress/menu_created':
			/* translators: %s: menu name. */
			return sprintf( __( 'Menu created: "%s"', 'sitekeel' ), $title );
		case 'wordpress/menu_changed':
			/* translators: %s: menu name. */
			return sprintf( __( 'Menu changed: "%s"', 'sitekeel' ), $title );
		case 'wordpress/menu_deleted':
			/* translators: %s: menu name. */
			return sprintf( __( 'Menu deleted: "%s"', 'sitekeel' ), $title );
		case 'wordpress/navigation_changed':
			/* translators: %s: navigation menu name. */
			return sprintf( __( 'Navigation changed: "%s"', 'sitekeel' ), $title );
		case 'wordpress/template_part_changed':
			/* translators: %s: template part name, e.g. Header. */
			return sprintf( __( 'Template part changed: "%s"', 'sitekeel' ), $title );
		case 'wordpress/template_changed':
			/* translators: %s: template name. */
			return sprintf( __( 'Template changed: "%s"', 'sitekeel' ), $title );
		case 'wordpress/template_reset':
			/* translators: %s: template or template part name. */
			return sprintf( __( 'Template returned to the theme\'s version: "%s"', 'sitekeel' ), $title );

		case 'woocommerce/product_published':
			/* translators: %s: product name. */
			return sprintf( __( 'Product published: "%s"', 'sitekeel' ), $title );
		case 'woocommerce/product_unpublished':
			/* translators: %s: product name. */
			return sprintf( __( 'Product taken offline: "%s"', 'sitekeel' ), $title );
		case 'woocommerce/price_changed':
			/* translators: 1: product name, 2: old price, 3: new price. */
			return sprintf( __( 'Price of "%1$s" changed: %2$s → %3$s', 'sitekeel' ), $title, skeel_or_dash( $get( 'before' ) ), skeel_or_dash( $get( 'after' ) ) );
		case 'woocommerce/sale_price_changed':
			/* translators: 1: product name, 2: old sale price, 3: new sale price. */
			return sprintf( __( 'Sale price of "%1$s" changed: %2$s → %3$s', 'sitekeel' ), $title, skeel_or_dash( $get( 'before' ) ), skeel_or_dash( $get( 'after' ) ) );
		case 'woocommerce/stock_status_changed':
			/* translators: 1: product name, 2: old status, 3: new status. */
			return sprintf( __( 'Stock status of "%1$s": %2$s → %3$s', 'sitekeel' ), $title, skeel_or_dash( $get( 'before' ) ), skeel_or_dash( $get( 'after' ) ) );

		case 'woocommerce/coupon_published':
			/* translators: %s: coupon code. */
			return sprintf( __( 'Coupon published: "%s"', 'sitekeel' ), $title );
		case 'woocommerce/coupon_unpublished':
			/* translators: %s: coupon code. */
			return sprintf( __( 'Coupon taken offline: "%s"', 'sitekeel' ), $title );
		case 'woocommerce/coupon_expired':
			/* translators: %s: coupon code. */
			return sprintf( __( 'Coupon expired: "%s"', 'sitekeel' ), $title );
		case 'woocommerce/shipping_zone_changed':
			/* translators: %s: shipping zone name. */
			return sprintf( __( 'Shipping zone saved: "%s"', 'sitekeel' ), $title );
		case 'woocommerce/shipping_zone_deleted':
			/* translators: %s: shipping zone ID like #3. */
			return sprintf( __( 'Shipping zone %s deleted', 'sitekeel' ), $title );
		case 'woocommerce/shipping_method_added':
			/* translators: 1: shipping method, 2: shipping zone name. */
			return sprintf( __( 'Shipping method %1$s added to "%2$s"', 'sitekeel' ), $get( 'method' ), $get( 'zone' ) );
		case 'woocommerce/shipping_method_removed':
			/* translators: 1: shipping method, 2: shipping zone name. */
			return sprintf( __( 'Shipping method %1$s removed from "%2$s"', 'sitekeel' ), $get( 'method' ), $get( 'zone' ) );
		case 'woocommerce/shipping_method_enabled':
			/* translators: 1: shipping method, 2: shipping zone name. */
			return sprintf( __( 'Shipping method %1$s switched on in "%2$s"', 'sitekeel' ), $get( 'method' ), $get( 'zone' ) );
		case 'woocommerce/shipping_method_disabled':
			/* translators: 1: shipping method, 2: shipping zone name. */
			return sprintf( __( 'Shipping method %1$s switched off in "%2$s"', 'sitekeel' ), $get( 'method' ), $get( 'zone' ) );
		case 'woocommerce/shipping_method_changed':
			/* translators: 1: shipping method, 2: shipping zone name, 3: list of setting names. */
			return sprintf( __( 'Shipping method %1$s in "%2$s" changed (%3$s)', 'sitekeel' ), $get( 'method' ), $get( 'zone' ), isset( $data['fields'] ) && is_array( $data['fields'] ) ? implode( ', ', array_map( 'strval', $data['fields'] ) ) : '' );
		case 'woocommerce/gateway_enabled':
			/* translators: %s: payment method name. */
			return sprintf( __( 'Payment method switched on: %s', 'sitekeel' ), $title );
		case 'woocommerce/gateway_disabled':
			/* translators: %s: payment method name. */
			return sprintf( __( 'Payment method switched off: %s', 'sitekeel' ), $title );
		case 'woocommerce/taxes_changed':
			return $onoff ? __( 'Taxes switched on', 'sitekeel' ) : __( 'Taxes switched off', 'sitekeel' );
		case 'woocommerce/prices_include_tax_changed':
			return $onoff ? __( 'Prices are now entered including tax', 'sitekeel' ) : __( 'Prices are now entered excluding tax', 'sitekeel' );
		case 'woocommerce/tax_rate_added':
		case 'woocommerce/tax_rate_changed':
		case 'woocommerce/tax_rate_deleted':
			$rate = trim( implode( ' ', array_filter( array( $get( 'country' ), $get( 'state' ), '' !== $get( 'rate' ) ? $get( 'rate' ) . '%' : '', '' !== $get( 'name' ) ? '"' . $get( 'name' ) . '"' : '' ) ) ) );
			$rate = '' === $rate ? $title : $rate;
			if ( 'tax_rate_added' === $row['event'] ) {
				/* translators: %s: tax rate, e.g. DE 19% "VAT". */
				return sprintf( __( 'Tax rate added: %s', 'sitekeel' ), $rate );
			}
			if ( 'tax_rate_deleted' === $row['event'] ) {
				/* translators: %s: tax rate ID like #4. */
				return sprintf( __( 'Tax rate deleted: %s', 'sitekeel' ), $rate );
			}
			/* translators: %s: tax rate, e.g. DE 19% "VAT". */
			return sprintf( __( 'Tax rate changed: %s', 'sitekeel' ), $rate );

		case 'heralda/bar_published':
			/* translators: %s: bar title. */
			return sprintf( __( 'Heralda bar turned on: "%s"', 'sitekeel' ), $title );
		case 'heralda/bar_unpublished':
			/* translators: %s: bar title. */
			return sprintf( __( 'Heralda bar turned off: "%s"', 'sitekeel' ), $title );
		case 'heralda/bar_schedule_changed':
			/* translators: %s: bar title. */
			return sprintf( __( 'Heralda bar schedule changed: "%s"', 'sitekeel' ), $title );
		case 'heralda/bar_targeting_changed':
			/* translators: %s: bar title. */
			return sprintf( __( 'Heralda bar pages changed: "%s"', 'sitekeel' ), $title );
		case 'heralda/bar_cta_changed':
			/* translators: %s: bar title. */
			return sprintf( __( 'Heralda bar button changed: "%s"', 'sitekeel' ), $title );

		case 'proofblocks/block_added':
			/* translators: 1: block name, 2: page title. */
			return sprintf( __( 'ProofBlocks %1$s added on "%2$s"', 'sitekeel' ), skeel_block_label( $get( 'block' ) ), $title );
		case 'proofblocks/block_removed':
			/* translators: 1: block name, 2: page title. */
			return sprintf( __( 'ProofBlocks %1$s removed from "%2$s"', 'sitekeel' ), skeel_block_label( $get( 'block' ) ), $title );

		case 'filigrane/settings_changed':
			$fields = isset( $data['fields'] ) && is_array( $data['fields'] ) ? array_diff( array_map( 'strval', $data['fields'] ), array( 'enabled' ) ) : array();
			$fields = implode( ', ', $fields );
			if ( 'on' === $get( 'enabled' ) ) {
				/* translators: %s: list of other setting names. */
				return '' === $fields ? __( 'Watermarks switched on', 'sitekeel' ) : sprintf( __( 'Watermarks switched on (also changed: %s)', 'sitekeel' ), $fields );
			}
			if ( 'off' === $get( 'enabled' ) ) {
				/* translators: %s: list of other setting names. */
				return '' === $fields ? __( 'Watermarks switched off', 'sitekeel' ) : sprintf( __( 'Watermarks switched off (also changed: %s)', 'sitekeel' ), $fields );
			}
			/* translators: %s: list of setting names. */
			return sprintf( __( 'Watermark settings changed (%s)', 'sitekeel' ), $fields );

		case 'note/added':
			if ( ! empty( $row['object_id'] ) ) {
				/* translators: 1: product, page or bar the note is about, 2: note text. */
				return sprintf( __( 'Note on "%1$s": %2$s', 'sitekeel' ), $title, $get( 'text' ) );
			}
			/* translators: %s: note text written by a store manager. */
			return sprintf( __( 'Note: %s', 'sitekeel' ), $get( 'text' ) );

		case 'tillkeeper/agent_write':
			/* translators: 1: ability name, 2: object. */
			return sprintf( __( 'AI agent change via %1$s on %2$s', 'sitekeel' ), $get( 'ability' ), $title );

		case 'tillkeeper/agent_requested':
			/* translators: 1: ability name, 2: object. */
			return sprintf( __( 'AI agent asked to run %1$s on %2$s (waiting for approval)', 'sitekeel' ), $get( 'ability' ), $title );

		case 'tillkeeper/agent_rejected':
			/* translators: 1: ability name, 2: object. */
			return sprintf( __( 'AI agent request rejected: %1$s on %2$s', 'sitekeel' ), $get( 'ability' ), $title );

		case 'tillkeeper/agent_approval_failed':
			/* translators: 1: ability name, 2: object. */
			return sprintf( __( 'Approved AI agent request failed to run: %1$s on %2$s', 'sitekeel' ), $get( 'ability' ), $title );
	}

	/* translators: 1: source, 2: event name. */
	return sprintf( __( '%1$s: %2$s', 'sitekeel' ), $row['source'], str_replace( '_', ' ', $row['event'] ) );
}

/**
 * @param string $value Value.
 * @return string Value or an em dash for empty.
 */
function skeel_or_dash( $value ) {
	return '' === $value ? '—' : $value;
}

/**
 * @param string $block Block name like 'proofblocks/banner'.
 * @return string Short label.
 */
function skeel_block_label( $block ) {
	$labels = array(
		'proofblocks/banner'        => __( 'Banner', 'sitekeel' ),
		'proofblocks/counter'       => __( 'Counter', 'sitekeel' ),
		'proofblocks/pricing-table' => __( 'Pricing Table', 'sitekeel' ),
	);
	return isset( $labels[ $block ] ) ? $labels[ $block ] : $block;
}
