<?php
/**
 * Plugin Name: PlusMagi Archives Select Box
 * Plugin URI:  https://plusmagi.com
 * Description: A lightweight WordPress plugin to display monthly/yearly archives in a clean select box.
 * Version:     1.1.0
 * Author:      PlusMagi
 * License:     GPLv2 or later
 * Text Domain: plusmagi-post-archives
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class PlusMagi_Archives_Select {

    public static function init() {
        add_shortcode( 'plusmagi_archives', [ __CLASS__, 'render_shortcode' ] );
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
    }

    public static function enqueue_assets() {
        $script = "document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('pm-archives-select')) {
                if (e.target.value) window.location.href = e.target.value;
            }
        });";
        wp_add_inline_script( 'jquery', $script ); // ปรับให้ใช้ร่วมกับ theme ได้ง่าย
    }

    public static function render_shortcode( $atts ) {
        $atts = shortcode_atts( [
            'type'  => 'monthly',
            'label' => __( 'Select Month', 'plusmagi-post-archives' ),
            'count' => 1,
        ], $atts );

        global $wpdb;
        $archives = wp_get_archives( [
            'type'            => sanitize_text_field( $atts['type'] ),
            'format'          => 'option',
            'show_post_count' => (bool) $atts['count'],
            'echo'            => 0,
        ] );

        if ( ! $archives ) return '';

        ob_start(); ?>
        <div class="pm-archives-wrapper">
            <select class="pm-archives-select" style="width:100%; padding:8px; border-radius:4px;">
                <option value="" disabled selected><?php echo esc_html( $atts['label'] ); ?></option>
                <?php echo $archives; ?>
            </select>
        </div>
        <?php
        return ob_get_clean();
    }
}

PlusMagi_Archives_Select::init();