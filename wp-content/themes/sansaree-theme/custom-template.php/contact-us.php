<?php
/**
 * Template Name: Contact Us
 *
 * Simple Contact Us page template matching the Sansaree theme.
 *
 * @package sansaree-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sansaree_contact_errors = array();
$sansaree_contact_values = array(
	'name'    => '',
	'email'   => '',
	'message' => '',
);
$sansaree_contact_sent   = ( isset( $_GET['contact_status'] ) && 'sent' === $_GET['contact_status'] );
$sansaree_contact_failed = false;

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['sansaree_contact_submit'] ) ) {
	$nonce = isset( $_POST['sansaree_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['sansaree_contact_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'sansaree_contact_form' ) ) {
		$sansaree_contact_errors['general'] = __( 'Security verification failed. Please refresh the page and try again.', 'sansaree-theme' );
	} elseif ( ! empty( $_POST['sansaree_website'] ) ) {
		// Honeypot triggered: silently redirect as if sent.
		wp_safe_redirect( add_query_arg( 'contact_status', 'sent', get_permalink() ) . '#sansaree-contact-section' );
		exit;
	} else {
		$sansaree_contact_values['name']    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
		$sansaree_contact_values['email']   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
		$sansaree_contact_values['message'] = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

		if ( '' === trim( $sansaree_contact_values['name'] ) ) {
			$sansaree_contact_errors['name'] = __( 'Please enter your name.', 'sansaree-theme' );
		}

		if ( '' === trim( $sansaree_contact_values['email'] ) ) {
			$sansaree_contact_errors['email'] = __( 'Please enter your email address.', 'sansaree-theme' );
		} elseif ( ! is_email( $sansaree_contact_values['email'] ) ) {
			$sansaree_contact_errors['email'] = __( 'Please enter a valid email address.', 'sansaree-theme' );
		}

		if ( '' === trim( $sansaree_contact_values['message'] ) ) {
			$sansaree_contact_errors['message'] = __( 'Please enter your message.', 'sansaree-theme' );
		}

		if ( empty( $sansaree_contact_errors ) ) {
			// Determine recipient email: Contact Form Recipient Email -> General Email -> WordPress Admin Email.
			$recipient_email = '';
			if ( function_exists( 'sansaree_get_option' ) ) {
				$configured_contact = sanitize_email( sansaree_get_option( 'contact_email' ) );
				$configured_general = sanitize_email( sansaree_get_option( 'email' ) );
				if ( is_email( $configured_contact ) ) {
					$recipient_email = $configured_contact;
				} elseif ( is_email( $configured_general ) ) {
					$recipient_email = $configured_general;
				}
			}
			if ( ! is_email( $recipient_email ) ) {
				$recipient_email = sanitize_email( get_option( 'admin_email' ) );
			}

			$site_name    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
			$safe_name    = str_replace( array( "\r", "\n" ), '', $sansaree_contact_values['name'] );
			$safe_email   = str_replace( array( "\r", "\n" ), '', $sansaree_contact_values['email'] );
			$mail_subject = sprintf(
				/* translators: 1: site name, 2: sender name */
				__( '[%1$s] New Contact Message from %2$s', 'sansaree-theme' ),
				$site_name,
				$safe_name
			);

			$mail_body = sprintf(
				"You have received a new message from your website contact form.\n\nName: %s\nEmail: %s\n\nMessage:\n%s\n",
				$sansaree_contact_values['name'],
				$sansaree_contact_values['email'],
				$sansaree_contact_values['message']
			);

			$headers = array(
				'Content-Type: text/plain; charset=UTF-8',
				sprintf( 'Reply-To: %s <%s>', $safe_name, $safe_email ),
			);

			$sent = wp_mail( $recipient_email, $mail_subject, $mail_body, $headers );

			if ( $sent ) {
				wp_safe_redirect( add_query_arg( 'contact_status', 'sent', get_permalink() ) . '#sansaree-contact-section' );
				exit;
			} else {
				$sansaree_contact_failed = true;
			}
		}
	}
}

$store_address = function_exists( 'sansaree_get_option' ) ? trim( (string) sansaree_get_option( 'address' ) ) : '';
$store_phone   = function_exists( 'sansaree_get_option' ) ? trim( (string) sansaree_get_option( 'phone' ) ) : '';
$store_email   = function_exists( 'sansaree_get_option' ) ? trim( (string) sansaree_get_option( 'email' ) ) : '';

get_header();
?>

<style>
	.tf-page-title.sansaree-contact-page-title {
		background-image: none;
		background-color: #f6f6f6;
		border-bottom: 1px solid #ebebeb;
	}
	.sansaree-contact-info-box {
		padding: 32px;
		background-color: #f9f9f9;
		border: 1px solid #ebebeb;
		border-radius: 4px;
		height: 100%;
	}
	.sansaree-contact-info-box .contact-heading {
		font-size: 28px;
		line-height: 36px;
		font-weight: 400;
		margin-bottom: 12px;
	}
	.sansaree-contact-info-box .contact-intro {
		color: var(--text-2, #545454);
		font-size: 15px;
		line-height: 24px;
		margin-bottom: 28px;
	}
	.sansaree-contact-detail-item {
		margin-bottom: 20px;
	}
	.sansaree-contact-detail-item:last-child {
		margin-bottom: 0;
	}
	.sansaree-contact-detail-item .detail-label {
		font-size: 13px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.6px;
		color: var(--main, #000000);
		margin-bottom: 6px;
	}
	.sansaree-contact-detail-item .detail-value {
		font-size: 15px;
		line-height: 24px;
		color: var(--text-2, #545454);
	}
	.sansaree-contact-form-wrap {
		padding: 32px;
		border: 1px solid #ebebeb;
		border-radius: 4px;
		background-color: #ffffff;
	}
	.sansaree-contact-form-wrap .form-heading {
		font-size: 28px;
		line-height: 36px;
		font-weight: 400;
		margin-bottom: 20px;
	}
	.sansaree-contact-form .tf-field.style-1 textarea.tf-input {
		height: auto;
		min-height: 140px;
		padding-top: 26px;
		resize: vertical;
	}
	.sansaree-contact-form .tf-field.style-1 textarea.tf-input ~ .tf-field-label {
		top: 22px;
		transform: none;
	}
	.sansaree-contact-form .tf-field.style-1 textarea.tf-input:not(:placeholder-shown) ~ .tf-field-label,
	.sansaree-contact-form .tf-field.style-1 textarea.tf-input:focus ~ .tf-field-label {
		top: 6px;
		left: 14px;
		transform: scale(0.8);
	}
	.sansaree-field-error {
		color: #c62828;
		font-size: 13px;
		margin-top: 6px;
		display: block;
	}
	.sansaree-contact-alert {
		padding: 14px 18px;
		border-radius: 3px;
		margin-bottom: 20px;
		font-size: 14px;
		line-height: 22px;
	}
	.sansaree-contact-alert.is-success {
		background-color: #edf7ed;
		border: 1px solid #b7dfb9;
		color: #1e4620;
	}
	.sansaree-contact-alert.is-error {
		background-color: #fdecea;
		border: 1px solid #f5c2c0;
		color: #611a15;
	}
	.sansaree-hp-field {
		position: absolute;
		left: -9999px;
		width: 1px;
		height: 1px;
		overflow: hidden;
	}
	@media (max-width: 767px) {
		.sansaree-contact-info-box,
		.sansaree-contact-form-wrap {
			padding: 22px;
		}
	}
</style>

<!-- page-title -->
<div class="tf-page-title sansaree-contact-page-title">
	<div class="container-full">
		<div class="heading text-center"><?php echo esc_html( get_the_title() ? get_the_title() : __( 'Contact Us', 'sansaree-theme' ) ); ?></div>
		<ul class="breadcrumbs d-flex align-items-center justify-content-center">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'sansaree-theme' ); ?></a></li>
			<li aria-hidden="true"><i class="icon-arrow-right"></i></li>
			<li><?php echo esc_html( get_the_title() ? get_the_title() : __( 'Contact Us', 'sansaree-theme' ) ); ?></li>
		</ul>
	</div>
</div>
<!-- /page-title -->

<main id="primary" class="site-main">
	<section id="sansaree-contact-section" class="flat-spacing-11">
		<div class="container">
			<div class="row g-4">
				<div class="col-lg-5 col-12">
					<div class="sansaree-contact-info-box">
						<h2 class="contact-heading"><?php esc_html_e( 'Get in Touch', 'sansaree-theme' ); ?></h2>
						<p class="contact-intro">
							<?php esc_html_e( 'Have a question about our collections, sizing, or your order? We would love to hear from you. Send us a message and our team will get back to you as soon as possible.', 'sansaree-theme' ); ?>
						</p>

						<div class="sansaree-contact-detail-item">
							<div class="detail-label"><?php esc_html_e( 'Store Address', 'sansaree-theme' ); ?></div>
							<div class="detail-value">
								<?php if ( ! empty( $store_address ) ) : ?>
									<?php echo nl2br( esc_html( $store_address ) ); ?>
								<?php else : ?>
									<?php esc_html_e( 'Sansaree Store — Please configure your store address in Theme Options > General Settings.', 'sansaree-theme' ); ?>
								<?php endif; ?>
							</div>
						</div>

						<?php if ( ! empty( $store_phone ) ) : ?>
							<div class="sansaree-contact-detail-item">
								<div class="detail-label"><?php esc_html_e( 'Phone', 'sansaree-theme' ); ?></div>
								<div class="detail-value">
									<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $store_phone ) ); ?>">
										<?php echo esc_html( $store_phone ); ?>
									</a>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $store_email ) ) : ?>
							<div class="sansaree-contact-detail-item">
								<div class="detail-label"><?php esc_html_e( 'Email', 'sansaree-theme' ); ?></div>
								<div class="detail-value">
									<a href="mailto:<?php echo esc_attr( $store_email ); ?>">
										<?php echo esc_html( $store_email ); ?>
									</a>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="col-lg-7 col-12">
					<div class="sansaree-contact-form-wrap">
						<h2 class="form-heading"><?php esc_html_e( 'Send Us a Message', 'sansaree-theme' ); ?></h2>

						<?php if ( $sansaree_contact_sent ) : ?>
							<div class="sansaree-contact-alert is-success" role="status">
								<?php esc_html_e( 'Thank you for reaching out! Your message has been sent and we will get back to you shortly.', 'sansaree-theme' ); ?>
							</div>
						<?php elseif ( $sansaree_contact_failed ) : ?>
							<div class="sansaree-contact-alert is-error" role="alert">
								<?php esc_html_e( 'Sorry, we could not send your message right now. Please try again later or reach out to us directly.', 'sansaree-theme' ); ?>
							</div>
						<?php elseif ( ! empty( $sansaree_contact_errors['general'] ) ) : ?>
							<div class="sansaree-contact-alert is-error" role="alert">
								<?php echo esc_html( $sansaree_contact_errors['general'] ); ?>
							</div>
						<?php endif; ?>

						<form class="sansaree-contact-form" id="sansaree-contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#sansaree-contact-section" novalidate>
							<?php wp_nonce_field( 'sansaree_contact_form', 'sansaree_contact_nonce' ); ?>

							<div class="sansaree-hp-field" aria-hidden="true">
								<label for="sansaree_website"><?php esc_html_e( 'Website', 'sansaree-theme' ); ?></label>
								<input type="text" id="sansaree_website" name="sansaree_website" tabindex="-1" autocomplete="off" value="">
							</div>

							<div class="mb_20">
								<div class="tf-field style-1">
									<input
										class="tf-field-input tf-input"
										placeholder=" "
										type="text"
										id="contact_name"
										name="contact_name"
										value="<?php echo esc_attr( $sansaree_contact_values['name'] ); ?>"
										required
									>
									<label class="tf-field-label fw-4 text_black-2" for="contact_name"><?php esc_html_e( 'Name *', 'sansaree-theme' ); ?></label>
								</div>
								<span class="sansaree-field-error" id="error_contact_name" <?php echo empty( $sansaree_contact_errors['name'] ) ? 'style="display:none;"' : ''; ?>>
									<?php echo ! empty( $sansaree_contact_errors['name'] ) ? esc_html( $sansaree_contact_errors['name'] ) : ''; ?>
								</span>
							</div>

							<div class="mb_20">
								<div class="tf-field style-1">
									<input
										class="tf-field-input tf-input"
										placeholder=" "
										type="email"
										id="contact_email"
										name="contact_email"
										value="<?php echo esc_attr( $sansaree_contact_values['email'] ); ?>"
										required
									>
									<label class="tf-field-label fw-4 text_black-2" for="contact_email"><?php esc_html_e( 'Email *', 'sansaree-theme' ); ?></label>
								</div>
								<span class="sansaree-field-error" id="error_contact_email" <?php echo empty( $sansaree_contact_errors['email'] ) ? 'style="display:none;"' : ''; ?>>
									<?php echo ! empty( $sansaree_contact_errors['email'] ) ? esc_html( $sansaree_contact_errors['email'] ) : ''; ?>
								</span>
							</div>

							<div class="mb_20">
								<div class="tf-field style-1">
									<textarea
										class="tf-field-input tf-input"
										placeholder=" "
										id="contact_message"
										name="contact_message"
										rows="5"
										required
									><?php echo esc_textarea( $sansaree_contact_values['message'] ); ?></textarea>
									<label class="tf-field-label fw-4 text_black-2" for="contact_message"><?php esc_html_e( 'Message *', 'sansaree-theme' ); ?></label>
								</div>
								<span class="sansaree-field-error" id="error_contact_message" <?php echo empty( $sansaree_contact_errors['message'] ) ? 'style="display:none;"' : ''; ?>>
									<?php echo ! empty( $sansaree_contact_errors['message'] ) ? esc_html( $sansaree_contact_errors['message'] ) : ''; ?>
								</span>
							</div>

							<div>
								<button type="submit" name="sansaree_contact_submit" value="1" class="tf-btn w-100 radius-3 btn-fill animate-hover-btn justify-content-center">
									<span><?php esc_html_e( 'Send Message', 'sansaree-theme' ); ?></span>
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<script>
(function () {
	var form = document.getElementById('sansaree-contact-form');
	if (!form) {
		return;
	}

	var nameInput = document.getElementById('contact_name');
	var emailInput = document.getElementById('contact_email');
	var messageInput = document.getElementById('contact_message');

	var nameError = document.getElementById('error_contact_name');
	var emailError = document.getElementById('error_contact_email');
	var messageError = document.getElementById('error_contact_message');

	function showError(el, msg) {
		el.textContent = msg;
		el.style.display = msg ? 'block' : 'none';
	}

	function isValidEmail(value) {
		return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
	}

	form.addEventListener('submit', function (event) {
		var hasError = false;

		var nameVal = nameInput.value.trim();
		var emailVal = emailInput.value.trim();
		var messageVal = messageInput.value.trim();

		if (!nameVal) {
			showError(nameError, 'Please enter your name.');
			hasError = true;
		} else {
			showError(nameError, '');
		}

		if (!emailVal) {
			showError(emailError, 'Please enter your email address.');
			hasError = true;
		} else if (!isValidEmail(emailVal)) {
			showError(emailError, 'Please enter a valid email address.');
			hasError = true;
		} else {
			showError(emailError, '');
		}

		if (!messageVal) {
			showError(messageError, 'Please enter your message.');
			hasError = true;
		} else {
			showError(messageError, '');
		}

		if (hasError) {
			event.preventDefault();
		}
	});
})();
</script>

<?php
get_footer();
