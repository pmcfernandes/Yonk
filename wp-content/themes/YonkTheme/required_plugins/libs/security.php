<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class WP_Security_Boost {
    /** Number of allowed failed logins per identity. */
    const FAILED_LOGIN_LIMIT = 5;

    /** Lockout duration in seconds. */
    const LOCKOUT_DURATION = 15 * MINUTE_IN_SECONDS;

    public function __construct() {
        // Hook into WordPress
        add_action('init', array($this, 'init_security_measures'));
        add_filter('authenticate', array($this, 'check_failed_login'), 30, 3);
        add_action('wp_login_failed', array($this, 'log_failed_login'));
        add_filter('wp_headers', array($this, 'add_security_headers'));

        // Strong passwords on every flow that sets one (reset form, profile, registration).
        add_action('validate_password_reset', array($this, 'check_password_strength'), 10, 2);
        add_action('user_profile_update_errors', array($this, 'check_profile_password'), 10, 3);
        add_action('registration_errors', array($this, 'check_registration_password'), 10, 3);
    }

    public function init_security_measures() {
        // Disable user enumeration
        if (!is_admin() && isset($_GET['author'])) {
            wp_safe_redirect(home_url(), 301);
            exit;
        }

        // Disable file editing in the WordPress dashboard.
        // Note: prefer defining DISALLOW_FILE_EDIT in wp-config.php.
        if (!defined('DISALLOW_FILE_EDIT')) {
            define('DISALLOW_FILE_EDIT', true);
        }
    }

    /**
     * Build the transient key for a login identity (username + IP),
     * so attackers cannot lock out arbitrary accounts from a single machine.
     */
    private function login_key($username) {
        $user = strtolower(trim((string) $username));
        $ip   = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
        return substr(md5($user . '|' . $ip), 0, 32);
    }

    public function check_failed_login($user, $username, $password) {
        $failed_login_count = get_transient('failed_login_count_' . $this->login_key($username));

        if ($failed_login_count && $failed_login_count >= self::FAILED_LOGIN_LIMIT) {
            $lockout_time = get_transient('login_lockout_' . $this->login_key($username));
            if ($lockout_time) {
                $minutes = max(1, (int) ceil(($lockout_time - time()) / 60));
                return new WP_Error('too_many_failed_logins', sprintf(__('Too many failed login attempts. Please try again in %d minutes.', 'yonktheme'), $minutes));
            }
        }

        return $user;
    }

    public function log_failed_login($username) {
        $key = $this->login_key($username);

        $failed_login_count = get_transient('failed_login_count_' . $key);
        $failed_login_count = $failed_login_count ? $failed_login_count + 1 : 1;

        if ($failed_login_count >= self::FAILED_LOGIN_LIMIT) {
            set_transient('login_lockout_' . $key, time() + self::LOCKOUT_DURATION, self::LOCKOUT_DURATION);
            set_transient('failed_login_count_' . $key, $failed_login_count, self::LOCKOUT_DURATION);
        } else {
            set_transient('failed_login_count_' . $key, $failed_login_count, 12 * HOUR_IN_SECONDS);
        }
    }

    public function add_security_headers($headers) {
        $headers['X-Frame-Options'] = 'SAMEORIGIN';
        // Deprecated header: modern recommendation is "0" (the old value could enable XSS in legacy browsers).
        $headers['X-XSS-Protection'] = '0';
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
        // Only include subdomains/preload if every subdomain is served over HTTPS.
        $headers['Strict-Transport-Security'] = 'max-age=31536000';

        return $headers;
    }

    /**
     * Enforce a strong password on the password reset form (wp-login.php?action=resetpass).
     */
    public function check_password_strength($errors, $user_data) {
        if (isset($_POST['pass1']) && !empty($_POST['pass1'])) {
            $password = wp_unslash($_POST['pass1']);
            if (!$this->is_password_strong($password)) {
                $errors->add('weak_password', $this->password_error_message());
            }
        }
    }

    /**
     * Enforce a strong password when a user profile is updated.
     */
    public function check_profile_password($errors, $update, $user) {
        if (!$update || !isset($_POST['pass1']) || empty($_POST['pass1'])) {
            return;
        }
        $password = wp_unslash($_POST['pass1']);
        if (!$this->is_password_strong($password)) {
            $errors->add('weak_password', $this->password_error_message());
        }
    }

    /**
     * Enforce a strong password on user registration.
     */
    public function check_registration_password($errors, $sanitized_user_login, $user_email) {
        if (isset($_POST['pass1']) && !empty($_POST['pass1'])) {
            $password = wp_unslash($_POST['pass1']);
            if (!$this->is_password_strong($password)) {
                $errors->add('weak_password', $this->password_error_message());
            }
        }
    }

    private function password_error_message() {
        return __('Please choose a stronger password. It should be at least 12 characters long and include uppercase and lowercase letters, numbers, and special characters.', 'yonktheme');
    }

    private function is_password_strong($password) {
        if (strlen($password) < 12) {
            return false;
        }
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
            return false;
        }
        return true;
    }
}

// Initialize the plugin
new WP_Security_Boost();
