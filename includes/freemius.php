<?php
/**
 * Freemius SDK bootstrap.
 *
 * IMPORTANT: This must be loaded before anything else in the plugin
 * (see elementor-control-grid.php). Do not add any other logic here.
 *
 * @package Elementor_Control_Grid
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

if ( ! function_exists( 'ecg_fs' ) ) {
    /**
     * Create a helper function for easy SDK access.
     *
     * @return Freemius
     */
    function ecg_fs() {
        global $ecg_fs;

        if ( ! isset( $ecg_fs ) ) {
            // Include Freemius SDK.
            require_once __DIR__ . '/../freemius/start.php';

            $ecg_fs = fs_dynamic_init( [
                // TODO: Replace with the real values from your Freemius
                // dashboard once the product has been created
                // (https://dashboard.freemius.com -> Add New Product).
                'id'                  => '0000',
                'slug'                => 'elementor-control-grid',
                'premium_slug'        => 'elementor-control-grid-pro',
                'type'                => 'plugin',
                'public_key'          => 'pk_XXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
                'is_premium'          => false,
                // If your plugin is a serviceware, set this option to false.
                'is_org_compliant'    => true,
                'premium_suffix'      => 'Pro',
                // Set the parent plugin's text domain here for auto translations.
                'has_premium_version' => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                'menu'                => [
                    'slug'    => 'elementor-control-grid',
                    'support' => false,
                ],
            ] );
        }

        return $ecg_fs;
    }

    // Init Freemius.
    ecg_fs();
    // Signal that SDK was initiated.
    do_action( 'ecg_fs_loaded' );
}
