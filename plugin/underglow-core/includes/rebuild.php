<?php
// Tells GitHub to rebuild the Next.js site when a treatment changes.
defined( 'ABSPATH' ) || exit;

const UNDERGLOW_REBUILD_EVENT = 'underglow_rebuild';

add_action( 'save_post_treatment', 'underglow_queue_rebuild', 10, 2 );
add_action( 'trashed_post', 'underglow_queue_rebuild_for_trash' );
add_action( UNDERGLOW_REBUILD_EVENT, 'underglow_send_rebuild' );

function underglow_queue_rebuild( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || 'auto-draft' === $post->post_status ) {
		return;
	}
	// Several saves in a row send one rebuild.
	if ( ! wp_next_scheduled( UNDERGLOW_REBUILD_EVENT ) ) {
		wp_schedule_single_event( time() + 30, UNDERGLOW_REBUILD_EVENT );
	}
}

function underglow_queue_rebuild_for_trash( $post_id ) {
	if ( 'treatment' === get_post_type( $post_id ) ) {
		underglow_queue_rebuild( $post_id, get_post( $post_id ) );
	}
}

function underglow_rebuild_settings() {
	return wp_parse_args(
		get_option( 'underglow_rebuild', array() ),
		array(
			'repository' => 'jmacaday0923/underglow-next',
			'token'      => '',
			'last'       => '',
		)
	);
}

function underglow_send_rebuild() {
	$settings = underglow_rebuild_settings();
	if ( '' === $settings['token'] || ! preg_match( '#^[\w.-]+/[\w.-]+$#', $settings['repository'] ) ) {
		return;
	}

	$response = wp_remote_post(
		"https://api.github.com/repos/{$settings['repository']}/dispatches",
		array(
			'timeout' => 15,
			'headers' => array(
				'Accept'               => 'application/vnd.github+json',
				'Authorization'        => 'Bearer ' . $settings['token'],
				'X-GitHub-Api-Version' => '2022-11-28',
				'User-Agent'           => 'underglow-wordpress',
			),
			'body'    => wp_json_encode( array( 'event_type' => 'content-updated' ) ),
		)
	);

	$code               = wp_remote_retrieve_response_code( $response );
	$settings['last']   = sprintf(
		'%s: %s',
		wp_date( 'j M Y, g:i a' ),
		204 === $code ? 'rebuild started' : 'GitHub answered ' . ( is_wp_error( $response ) ? $response->get_error_message() : $code )
	);
	update_option( 'underglow_rebuild', $settings, false );
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Next.js rebuild', 'Next.js rebuild', 'manage_options', 'underglow-rebuild', 'underglow_rebuild_page' );
	}
);

add_action(
	'admin_post_underglow_rebuild',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'underglow_rebuild' );

		$settings               = underglow_rebuild_settings();
		$settings['repository'] = sanitize_text_field( wp_unslash( $_POST['repository'] ?? '' ) );
		$token                  = trim( sanitize_text_field( wp_unslash( $_POST['token'] ?? '' ) ) );
		if ( '' !== $token ) {
			$settings['token'] = $token;
		}
		if ( ! empty( $_POST['forget'] ) ) {
			$settings['token'] = '';
		}
		update_option( 'underglow_rebuild', $settings, false );

		if ( ! empty( $_POST['now'] ) ) {
			underglow_send_rebuild();
		}

		wp_safe_redirect( admin_url( 'options-general.php?page=underglow-rebuild&saved=1' ) );
		exit;
	}
);

function underglow_rebuild_page() {
	$settings = underglow_rebuild_settings();
	?>
	<div class="wrap">
		<h1>Next.js rebuild</h1>
		<p>When a treatment is saved or deleted, this site asks GitHub to rebuild the Next.js version of Underglow, which reads its prices from here.</p>
		<?php if ( isset( $_GET['saved'] ) ) : ?>
			<div class="notice notice-success"><p>Saved.</p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="underglow_rebuild">
			<?php wp_nonce_field( 'underglow_rebuild' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="repository">GitHub repository</label></th>
					<td><input name="repository" id="repository" type="text" class="regular-text" value="<?php echo esc_attr( $settings['repository'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="token">Access token</label></th>
					<td>
						<input name="token" id="token" type="password" class="regular-text" autocomplete="off" placeholder="<?php echo $settings['token'] ? 'Saved. Paste a new one to replace it.' : ''; ?>">
						<p class="description">A fine-grained GitHub token for this one repository, with Contents set to read and write.</p>
						<?php if ( $settings['token'] ) : ?>
							<label><input type="checkbox" name="forget" value="1"> Remove the saved token</label>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row">Last rebuild</th>
					<td><?php echo esc_html( $settings['last'] ?: 'None yet' ); ?></td>
				</tr>
			</table>
			<p class="submit">
				<?php submit_button( 'Save', 'primary', 'save', false ); ?>
				<?php submit_button( 'Save and rebuild now', 'secondary', 'now', false ); ?>
			</p>
		</form>
	</div>
	<?php
}
