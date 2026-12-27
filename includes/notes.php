<?php
/**
 * Notes: what happened that the site can't see ("newsletter sent",
 * "supplier raised prices"), about the whole site or about one product,
 * page or bar. They are kept in the shared journal, so StoreWhy shows them
 * next to the numbers and the other way round.
 *
 * @package Sitekeel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param string $day 'Y-m-d' in site time.
 * @return int Unix timestamp for a note about that day, 0 when it is not a day or lies ahead.
 */
function skeel_note_time( $day ) {
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $day, wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $day || $day > wp_date( 'Y-m-d' ) ) {
		return 0;
	}
	// A note for today keeps the current time; one for another day sits at noon.
	return wp_date( 'Y-m-d' ) === $day ? time() : $date->setTime( 12, 0 )->getTimestamp();
}

/**
 * Adds or deletes a note from the timeline.
 */
function skeel_handle_note() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'sitekeel' ) );
	}
	check_admin_referer( 'skeel_note' );

	$notice = 'note_failed';
	if ( isset( $_POST['delete_note'] ) ) {
		$notice = cljournal_delete_note( absint( $_POST['delete_note'] ) ) ? 'note_deleted' : 'note_failed';
	} else {
		$time = skeel_note_time( isset( $_POST['note_day'] ) ? sanitize_text_field( wp_unslash( $_POST['note_day'] ) ) : '' );
		$text = isset( $_POST['note_text'] ) ? sanitize_text_field( wp_unslash( $_POST['note_text'] ) ) : '';
		if ( $time && cljournal_add_note( $text, $time ) ) {
			$notice = 'note_added';
		}
	}
	$back = wp_get_referer();
	wp_safe_redirect( add_query_arg( 'skeel-notice', $notice, remove_query_arg( 'skeel-notice', $back ? $back : admin_url( 'admin.php?page=sitekeel' ) ) ) );
	exit;
}
add_action( 'admin_post_skeel_note', 'skeel_handle_note' );

/**
 * The form above the timeline.
 */
function skeel_render_note_form() {
	$texts = array(
		'note_added'   => __( 'Note added.', 'sitekeel' ),
		'note_deleted' => __( 'Note deleted.', 'sitekeel' ),
		'note_failed'  => __( 'The note was not saved. Enter a text and a day that is not in the future.', 'sitekeel' ),
	);
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only notice after a nonce-checked redirect.
	$notice = isset( $_GET['skeel-notice'] ) ? sanitize_key( wp_unslash( $_GET['skeel-notice'] ) ) : '';
	if ( isset( $texts[ $notice ] ) ) {
		echo '<div class="notice ' . ( 'note_failed' === $notice ? 'notice-error' : 'notice-success' ) . ' is-dismissible"><p>' . esc_html( $texts[ $notice ] ) . '</p></div>';
	}
	?>
	<details class="skeel-note-box">
		<summary><?php esc_html_e( 'Add a note', 'sitekeel' ); ?></summary>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="skeel-filters">
			<input type="hidden" name="action" value="skeel_note" />
			<?php wp_nonce_field( 'skeel_note' ); ?>
			<label><?php esc_html_e( 'Day', 'sitekeel' ); ?> <input type="date" name="note_day" value="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" max="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" required /></label>
			<label><?php esc_html_e( 'What happened', 'sitekeel' ); ?> <input type="text" name="note_text" class="regular-text" maxlength="<?php echo esc_attr( (string) CLJOURNAL_NOTE_MAX_LENGTH ); ?>" required placeholder="<?php esc_attr_e( 'e.g. Moved to a new host', 'sitekeel' ); ?>" /></label>
			<?php submit_button( __( 'Add note', 'sitekeel' ), 'secondary', 'submit', false ); ?>
		</form>
		<p class="description"><?php esc_html_e( 'For what the timeline can\'t see by itself: a newsletter, a new host, work by an agency. Notes stay until you delete them, and StoreWhy shows them next to your sales. Please don\'t put customer details in notes.', 'sitekeel' ); ?></p>
	</details>
	<?php
}

/**
 * @param array $row Journal row of a note.
 */
function skeel_render_note_delete( array $row ) {
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="skeel-note-delete">
		<input type="hidden" name="action" value="skeel_note" />
		<?php wp_nonce_field( 'skeel_note', '_wpnonce', true ); ?>
		<input type="hidden" name="delete_note" value="<?php echo esc_attr( (string) $row['id'] ); ?>" />
		<button type="submit" class="button-link button-link-delete"><?php esc_html_e( 'Delete', 'sitekeel' ); ?><span class="screen-reader-text"> <?php echo esc_html( skeel_describe_event( $row ) ); ?></span></button>
	</form>
	<?php
}
