<?php
/**
 * The Supabase key the plugin sends to the CRM webhook (wordpress-webhook).
 *
 * It only has to pass the Supabase gateway: wordpress-webhook authenticates a
 * site by the api_key inside the payload, not by this key.
 *
 * Supabase retires the legacy anon JWT in 2027. Every site stored that JWT in
 * the superman_links_supabase_key option at activation, and an update does not
 * run the activation hook. So superman_links_migrate_supabase_key() runs on
 * every load and replaces a stored legacy JWT with the publishable key. It
 * writes only when the stored value is a legacy JWT or empty, so it costs one
 * autoloaded option read per request.
 *
 * Measured 2027-01-02 against the live gateway: "Authorization: Bearer
 * <publishable key>" passes the gateway on a verify_jwt function. That is the
 * header the plugin already sends. A publishable key is public by design.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SUPERMAN_LINKS_SUPABASE_PUBLISHABLE_KEY', 'sb_publishable_DsO4iXPREhD2ztawnWyIRw_P0gKgarT');

/**
 * Replace a legacy (JWT) or missing Supabase key with the publishable key.
 * Returns true when it wrote the option.
 */
function superman_links_migrate_supabase_key() {
    $stored = get_option('superman_links_supabase_key', '');
    if (!is_string($stored)) {
        $stored = '';
    }
    if ($stored !== '' && strpos($stored, 'eyJ') !== 0) {
        return false; // already a new-format key
    }
    update_option('superman_links_supabase_key', SUPERMAN_LINKS_SUPABASE_PUBLISHABLE_KEY);
    return true;
}
