<?php
/** Secure contact form. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class LazoTech_Contact {
	public static function init(): void {
		add_shortcode( 'lazotech_contact_form', array( self::class, 'shortcode' ) );
		add_action( 'admin_post_nopriv_lazotech_contact', array( self::class, 'submit' ) );
		add_action( 'admin_post_lazotech_contact', array( self::class, 'submit' ) );
	}

	public static function shortcode(): string {
		$status = isset( $_GET['contact_status'] ) ? sanitize_key( wp_unslash( $_GET['contact_status'] ) ) : '';
		ob_start();
		if ( 'success' === $status ) { echo '<div class="lt-form-notice lt-form-notice--success" role="status">Gracias. Recibimos tu mensaje y te contactaremos pronto.</div>'; }
		if ( 'error' === $status ) { echo '<div class="lt-form-notice lt-form-notice--error" role="alert">No pudimos enviar el mensaje. Revisa los datos e inténtalo nuevamente.</div>'; }
		?>
		<form class="lt-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="lazotech_contact">
			<input type="hidden" name="started" value="<?php echo esc_attr( time() ); ?>">
			<?php wp_nonce_field( 'lazotech_contact_submit', 'lt_contact_nonce' ); ?>
			<p class="lt-honeypot" aria-hidden="true"><label>Sitio web<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<div class="lt-form-grid">
				<p class="lt-field"><label for="lt-name">Nombre *</label><input id="lt-name" name="name" type="text" required minlength="2" maxlength="100" autocomplete="name"></p>
				<p class="lt-field"><label for="lt-email">Correo *</label><input id="lt-email" name="email" type="email" required maxlength="190" autocomplete="email"></p>
				<p class="lt-field"><label for="lt-phone">Teléfono</label><input id="lt-phone" name="phone" type="tel" maxlength="30" autocomplete="tel"></p>
				<p class="lt-field"><label for="lt-service">Servicio</label><select id="lt-service" name="service"><option value="">Seleccionar</option><option>Software a medida</option><option>Aplicación web o móvil</option><option>Sistema ERP</option><option>Automatización y datos</option><option>Ciberseguridad</option></select></p>
				<p class="lt-field lt-field--full"><label for="lt-message">¿Qué necesitas? *</label><textarea id="lt-message" name="message" rows="5" required minlength="10" maxlength="3000"></textarea></p>
				<p class="lt-field lt-field--full"><button class="button" type="submit">Enviar solicitud</button></p>
			</div>
		</form>
		<?php return (string) ob_get_clean();
	}

	public static function submit(): void {
		$referer = wp_get_referer() ?: home_url( '/' );
		$redirect = remove_query_arg( 'contact_status', $referer ) . '#contacto';
		if ( ! isset( $_POST['lt_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lt_contact_nonce'] ) ), 'lazotech_contact_submit' ) ) { self::fail( $redirect ); }
		if ( ! empty( $_POST['website'] ) || ! isset( $_POST['started'] ) || time() - absint( $_POST['started'] ) < 3 ) { self::fail( $redirect ); }

		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rate_key = 'lt_contact_' . md5( $ip );
		if ( get_transient( $rate_key ) ) { self::fail( $redirect ); }

		$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		if ( mb_strlen( $name ) < 2 || ! is_email( $email ) || mb_strlen( $message ) < 10 ) { self::fail( $redirect ); }

		$recipient = sanitize_email( get_option( 'lazotech_email', get_option( 'admin_email' ) ) );
		$subject = sprintf( '[LazoTech] Nueva solicitud de %s', $name );
		$body = "Nombre: {$name}\nCorreo: {$email}\nTeléfono: {$phone}\nServicio: {$service}\n\nMensaje:\n{$message}";
		$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' );
		if ( ! wp_mail( $recipient, $subject, $body, $headers ) ) { self::fail( $redirect ); }
		set_transient( $rate_key, 1, MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'contact_status', 'success', remove_query_arg( 'contact_status', $referer ) ) . '#contacto' ); exit;
	}
	private static function fail( string $redirect ): void { wp_safe_redirect( add_query_arg( 'contact_status', 'error', strtok( $redirect, '#' ) ) . '#contacto' ); exit; }
}

