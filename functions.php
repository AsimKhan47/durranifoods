<?php
// THEME SETUP
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    

    register_nav_menus([
       'durranimenu' => __('Durrani Menu', 'your-theme-textdomain')
    ]);
});

// LOAD CSS
add_action('wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'my-theme-style',
        get_template_directory_uri() . '/assets/css/style.css',
        [],
        time() // prevents cache issues
    );

});
// Add categories dropdown to Durrani Menu
// Append product categories to Durrani Menu with down arrow
add_filter('wp_nav_menu_items', function($items, $args) {
    if ($args->theme_location === 'durranimenu') {

        // Get WooCommerce product categories
        $terms = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
        ]);

        if (!empty($terms) && !is_wp_error($terms)) {
            $arrow_url = get_template_directory_uri() . '/images/down-arrow.png';

            // Build the Categories dropdown menu
            $categories_menu = '<li class="menu-item menu-item-has-children categories-dropdown">';
            $categories_menu .= '<a href="#">Categories <img src="' . esc_url($arrow_url) . '" alt="Down Arrow" class="down-arrow" /></a>';
            $categories_menu .= '<ul class="sub-menu">';
            foreach ($terms as $term) {
                $categories_menu .= '<li class="menu-item"><a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a></li>';
            }
            $categories_menu .= '</ul></li>';

            // Insert after Home menu item
            $search = 'Home'; // exact text of your Home menu item
            $pos = strpos($items, $search);

            if ($pos !== false) {
                // Insert categories after Home menu
                $items = substr_replace($items, $categories_menu, $pos + strlen($search), 0);
            } else {
                // fallback: append at the end if Home not found
                $items .= $categories_menu;
            }
        }
    }
    return $items;
}, 10, 2);

