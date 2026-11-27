<?php
/**
 * Theme functions and definitions.
 */
add_filter('term_description', 'do_shortcode');
add_filter('woocommerce_format_content', 'do_shortcode');



