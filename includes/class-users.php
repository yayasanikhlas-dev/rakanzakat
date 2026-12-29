<?php
/**
 * Portal admin accounts (role rz_manager). WordPress administrators and portal
 * admins may manage them. No path here grants the WordPress administrator role.
 *
 * @package RakanZakat
 */

defined( 'ABSPATH' ) || exit;

class RakanZakat_Users {

	const ROLE = 'rz_manager';

	public static function can_manage() {
		return current_user_can( 'manage_options' ) || current_user_can( 'rz_manage_portal' );
	}

	/**
	 * Create a portal admin, or grant the role to an existing account.
	 *
	 * @param array $input name, email, password (optional).
	 * @return string|WP_Error 'created', 'emailed' or 'granted'.
	 */
	public static function add( $input ) {
		if ( ! self::can_manage() ) {
			return new WP_Error( 'rz_user_cap', 'Akses ditolak.' );
		}

		$name     = sanitize_text_field( $input['name'] ?? '' );
		$email    = sanitize_email( $input['email'] ?? '' );
		$password = (string) ( $input['password'] ?? '' );

		if ( ! is_email( $email ) ) {
			return new WP_Error( 'rz_user_email', 'Sila masukkan emel yang sah.' );
		}

		$existing = get_user_by( 'email', $email );
		if ( $existing ) {
			// Keep their current roles and password; only add portal access.
			$existing->add_role( self::ROLE );
			return 'granted';
		}

		if ( strlen( $name ) < 2 ) {
			return new WP_Error( 'rz_user_name', 'Sila masukkan nama.' );
		}
		if ( '' !== $password && strlen( $password ) < 8 ) {
			return new WP_Error( 'rz_user_pass', 'Katalaluan sekurang-kurangnya 8 aksara.' );
		}

		$send_link = '' === $password;
		$user_id   = wp_insert_user(
			array(
				'user_login'   => sanitize_user( strtok( $email, '@' ) . wp_generate_password( 3, false, false ), true ),
				'user_email'   => $email,
				'user_pass'    => $send_link ? wp_generate_password( 32 ) : $password,
				'display_name' => $name,
				'role'         => self::ROLE,
			)
		);
		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}

		if ( $send_link ) {
			// WordPress emails a "set your password" link.
			wp_new_user_notification( $user_id, null, 'user' );
			return 'emailed';
		}
		return 'created';
	}

	/**
	 * Remove portal admin access. The WordPress account is not deleted.
	 */
	public static function revoke( $user_id ) {
		if ( ! self::can_manage() ) {
			return new WP_Error( 'rz_user_cap', 'Akses ditolak.' );
		}
		$user = get_userdata( (int) $user_id );
		if ( ! $user || ! in_array( self::ROLE, (array) $user->roles, true ) ) {
			return new WP_Error( 'rz_user_missing', 'Pengguna tidak dijumpai.' );
		}
		if ( (int) $user->ID === get_current_user_id() ) {
			return new WP_Error( 'rz_user_self', 'Anda tidak boleh membuang akses sendiri.' );
		}
		$user->remove_role( self::ROLE );
		return 'revoked';
	}

	/**
	 * WordPress administrators and portal admins.
	 */
	public static function all() {
		return get_users(
			array(
				'role__in' => array( 'administrator', self::ROLE ),
				'orderby'  => 'display_name',
			)
		);
	}
}
