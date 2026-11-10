<?php
/**
 * Plugin Name:       PlusMagi Post Archives
 * Description:       A lightweight WordPress plugin to display monthly/yearly archives in a clean select box grouped by year.
 * Version:           1.0.0
 * Requires at least: 5.3
 * Author:            PlusMagi
 * Author URI:        https://plusmagi.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       plusmagi-post-archives
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class PlusMagi_Post_Archives_Final {

    public static function init() {
        add_action('init', function () {
            register_block_type(__DIR__ . '/assets');
        });
        add_shortcode( 'plusmagi-post-archives', [ __CLASS__, 'render' ] );
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'assets' ] );

        // Auto-Activation Flag
        if ( ! get_option( 'pm_archives_v1_activated' ) ) {
            flush_rewrite_rules();
            update_option( 'pm_archives_v1_activated', time() );
        }
    }

    public static function register_core() {
        wp_register_script(
            'pm-archives-editor-js',
            plugins_url( 'assets/js/block.js', __FILE__ ),
            [ 'wp-blocks', 'wp-element', 'wp-editor' ],
            '1.0.0',
            true
        );

        if ( function_exists( 'register_block_type' ) ) {
            register_block_type( 'plusmagi/post-archives', [
                'editor_script'   => 'pm-archives-editor-js',
                'render_callback' => [ __CLASS__, 'render' ],
            ] );
        }
    }

    public static function assets() {
        $script = "document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('pm-archives-select') && e.target.value) {
                window.location.href = e.target.value;
            }
        });";
        wp_add_inline_script( 'jquery', $script );
    }

    public static function render( $atts = [] ) {
        $atts = shortcode_atts( [ 'label' => 'Select Month' ], $atts );
        global $wpdb;

        $cache_key = 'pm_archives_v1_final_cache';
        $archives  = wp_cache_get( $cache_key, 'plusmagi-post-archives' );

        if ( false === $archives ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
            $archives = $wpdb->get_results(
                "SELECT YEAR(post_date) as y, MONTH(post_date) as m, COUNT(ID) as c
                 FROM {$wpdb->posts}
                 WHERE post_type = 'post' AND post_status = 'publish'
                 GROUP BY y, m ORDER BY y DESC, m DESC"
            );
            wp_cache_set( $cache_key, $archives, 'plusmagi-post-archives', 3600 );
        }

        if ( empty( $archives ) ) return '';

        $html = '<div class="pm-archives-wrapper"><select class="pm-archives-select" style="width:100%; padding:10px; border-radius:4px; border:1px solid #ccc;">';
        $html .= '<option value="" disabled selected>' . esc_html( $atts['label'] ) . '</option>';
        $year = null;
        foreach ( $archives as $a ) {
            if ( (int)$a->y !== $year ) {
                if ( $year !== null ) $html .= '</optgroup>';
                $html .= '<optgroup label="' . esc_attr( $a->y ) . '">';
                $year = (int)$a->y;
            }
            $html .= sprintf( '<option value="%s">%s (%d)</option>', esc_url( get_month_link( $a->y, $a->m ) ), esc_html( date_i18n( 'F', mktime( 0, 0, 0, $a->m, 1, $a->y ) ) ), (int)$a->c );
        }
        $html .= '</optgroup></select></div>';
        return $html;
    }
}
PlusMagi_Post_Archives_Final::init();
