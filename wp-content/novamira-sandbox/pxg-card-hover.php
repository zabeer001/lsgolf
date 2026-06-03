<?php
/**
 * Shared PXG card hover styling for Elementor-built cards.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    ?>
    <style>
      .pxg-hover-card {
        transition: border-color 180ms ease, transform 180ms ease, box-shadow 180ms ease;
      }

      .pxg-hover-card:hover {
        border-color: rgba(201, 149, 47, .7) !important;
        transform: translateY(-2px);
      }
    </style>
    <?php
});
