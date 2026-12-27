<?php
/**
 * "History of changes" on the edit screen of a product, page, Heralda bar
 * or coupon: the latest changes to that one object, with a note field.
 *
 * @package Sitekeel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SKEEL_HISTORY_ROWS', 10 );

/**
 * @param int $post_id Post ID.
 * @return bool Whether the current user may see who changed what here.
 */
function skeel_can_see_history( $post_id ) {
	$can = ( current_user_can( 'manage_options' ) || current_user_can( 'manage_woocommerce' ) ) && current_user_can( 'edit_post', $post_id );

	/**
	 * Filters who sees the "History of changes" box. Administrators and shop
	 * managers by default.
	 *
	 * @param bool $can     Whether the current user sees it.
	 * @param int  $post_id Post ID.
	 */
	return (bool) apply_filters( 'skeel_can_see_history', $can, $post_id );
}

/**
 * @param string  $post_type Post type.
 * @param WP_Post $post      Post.
 */
function skeel_add_history_box( $post_type, $post ) {
	if ( ! isset( skeel_post_object_types()[ $post_type ] ) || ! $post instanceof WP_Post || 'auto-draft' === $post->post_status || ! function_exists( 'cljournal_query' ) || ! skeel_can_see_history( $post->ID ) ) {
		return;
	}
	add_meta_box( 'skeel-history', __( 'History of changes', 'sitekeel' ), 'skeel_render_history_box', $post_type, 'normal', 'low' );
	wp_enqueue_style( 'skeel-admin', SKEEL_PLUGIN_URL . 'assets/css/admin.css', array(), SKEEL_VERSION );
	wp_enqueue_script( 'skeel-history', SKEEL_PLUGIN_URL . 'assets/js/history.js', array(), SKEEL_VERSION, true );
	wp_localize_script(
		'skeel-history',
		'skeelHistory',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'failed'  => __( 'The note was not saved.', 'sitekeel' ),
		)
	);
}
add_action( 'add_meta_boxes', 'skeel_add_history_box', 10, 2 );

/**
 * @param WP_Post $post Post being edited.
 */
function skeel_render_history_box( $post ) {
	?>
	<div class="skeel-history" data-post="<?php echo esc_attr( (string) $post->ID ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'skeel_history_' . $post->ID ) ); ?>">
		<div class="skeel-history-list" aria-live="polite"><?php skeel_render_history_list( $post ); ?></div>
		<p class="skeel-history-note">
			<label for="skeel-history-text"><?php esc_html_e( 'Add a note', 'sitekeel' ); ?></label>
			<?php // No name attribute: the field belongs to this box, not to the form around it. ?>
			<input type="text" id="skeel-history-text" maxlength="<?php echo esc_attr( (string) CLJOURNAL_NOTE_MAX_LENGTH ); ?>" placeholder="<?php esc_attr_e( 'e.g. Supplier raised the price', 'sitekeel' ); ?>" />
			<button type="button" class="button skeel-history-add"><?php esc_html_e( 'Add note', 'sitekeel' ); ?></button>
			<span class="skeel-history-message" role="status"></span>
		</p>
	</div>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function skeel_render_history_list( $post ) {
	$type = skeel_post_object_types()[ $post->post_type ];
	$rows = cljournal_query(
		array(
			'object_type' => $type,
			'object_id'   => $post->ID,
			'limit'       => SKEEL_HISTORY_ROWS + 1,
		)
	);
	$more = count( $rows ) > SKEEL_HISTORY_ROWS;
	$rows = array_slice( $rows, 0, SKEEL_HISTORY_ROWS );

	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'No changes recorded yet. Sitekeel records them from the day it was activated.', 'sitekeel' ) . '</p>';
		return;
	}
	?>
	<ul>
		<?php foreach ( $rows as $row ) : ?>
			<li class="<?php echo skeel_is_important( $row ) ? 'skeel-important' : ''; ?>">
				<span class="skeel-history-when"><?php echo esc_html( get_date_from_gmt( $row['occurred_at'], get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?></span>
				<strong><?php echo esc_html( skeel_describe_event( $row ) ); ?></strong>
				<span class="skeel-history-who"><?php echo esc_html( skeel_actor_name( $row ) ); ?></span>
				<?php if ( 'note' === $row['source'] ) : ?>
					<button type="button" class="button-link button-link-delete skeel-history-delete" data-note="<?php echo esc_attr( (string) $row['id'] ); ?>"><?php esc_html_e( 'Delete', 'sitekeel' ); ?><span class="screen-reader-text"> <?php echo esc_html( skeel_describe_event( $row ) ); ?></span></button>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( current_user_can( 'manage_options' ) ) : ?>
		<p><a href="<?php echo esc_url( skeel_object_history_url( $type, $post->ID ) ); ?>"><?php echo $more ? esc_html__( 'All changes in the timeline', 'sitekeel' ) : esc_html__( 'Open in the timeline', 'sitekeel' ); ?></a></p>
	<?php elseif ( $more ) : ?>
		<p class="description">
			<?php
			/* translators: %d: number of changes. */
			echo esc_html( sprintf( __( 'The latest %d changes are shown.', 'sitekeel' ), SKEEL_HISTORY_ROWS ) );
			?>
		</p>
	<?php endif; ?>
	<?php
}

/**
 * @param string $type Object type.
 * @param int    $id   Object ID.
 * @return string Timeline showing only this object, over the whole history.
 */
function skeel_object_history_url( $type, $id ) {
	$periods = skeel_timeline_periods();
	return add_query_arg(
		array(
			'page'        => 'sitekeel',
			'object_type' => $type,
			'object_id'   => (int) $id,
			'days'        => in_array( 0, $periods, true ) ? 0 : max( $periods ),
		),
		admin_url( 'admin.php' )
	);
}

/**
 * @param array $row Journal row.
 * @return string Name of the person, or "System".
 */
function skeel_actor_name( array $row ) {
	$actor = (int) $row['actor_id'] ? get_userdata( (int) $row['actor_id'] ) : false;
	return $actor ? $actor->display_name : __( 'System', 'sitekeel' );
}

/**
 * Adds or deletes a note from the box, and answers with the new list.
 */
function skeel_ajax_history_note() {
	$post = get_post( isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the nonce belongs to this post and is checked on the next line.
	if ( ! $post || ! check_ajax_referer( 'skeel_history_' . $post->ID, 'nonce', false ) || ! isset( skeel_post_object_types()[ $post->post_type ] ) || ! skeel_can_see_history( $post->ID ) ) {
		wp_send_json_error( null, 403 );
	}
	$type = skeel_post_object_types()[ $post->post_type ];

	if ( ! empty( $_POST['delete'] ) ) {
		// Only a note that belongs to this object.
		$id   = absint( $_POST['delete'] );
		$here = cljournal_query(
			array(
				'source'      => 'note',
				'object_type' => $type,
				'object_id'   => $post->ID,
				'limit'       => 500,
			)
		);
		$done = in_array( $id, array_map( 'intval', wp_list_pluck( $here, 'id' ) ), true ) && cljournal_delete_note( $id );
	} else {
		$done = cljournal_add_note( isset( $_POST['text'] ) ? sanitize_text_field( wp_unslash( $_POST['text'] ) ) : '', time(), $type, $post->ID );
	}
	if ( ! $done ) {
		wp_send_json_error();
	}

	ob_start();
	skeel_render_history_list( $post );
	wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
add_action( 'wp_ajax_skeel_history_note', 'skeel_ajax_history_note' );
