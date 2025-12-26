<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Miiker&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">

  <!-- TOP BAR -->
  <div class="top-bar">

    <!-- LEFT: LOGO -->
   <div class="header-left">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
        <img src="<?php echo get_template_directory_uri(); ?>/images/mainlogo.png" 
             alt="<?php bloginfo('name'); ?>" 
             class="custom-logo" />
    </a>
</div>


    <!-- RIGHT: SEARCH + ICONS -->
    <div class="header-right">

    
      <!-- SEARCH FORM -->
     <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">

    <div class="search-wrapper">
        <!-- Category dropdown wrapper -->
        <div class="search-category-wrapper">
            <select name="product_cat" class="search-category">
                <option value="">All Categories</option>
                <?php
                $terms = get_terms([
                    'taxonomy' => 'product_cat',
                    'hide_empty' => true,
                ]);
                foreach ($terms as $term) {
                    echo '<option value="' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</option>';
                }
                ?>
            </select>
            <!-- Down arrow image -->
            <img src="<?php echo get_template_directory_uri(); ?>/images/Vector-15.png" alt="Down Arrow" class="category-arrow" />
        </div>

        <!-- Search input -->
        <input type="search" name="s" class="search-input" placeholder="Search products…" />
        <input type="hidden" name="post_type" value="product" />

        <!-- Search icon -->
        <button type="submit" class="search-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/images/search.png" alt="Search" />
        </button>
    </div>

</form>


      <!-- ICON BUTTONS -->
      <a href="#" class="icon-btn">    <img src="<?php echo get_template_directory_uri(); ?>/images/whishlist.png" alt="Search" /></a>

      <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="icon-btn">
        <img src="<?php echo get_template_directory_uri(); ?>/images/cart.png" alt="Search" />
      </a>

      <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="icon-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/images/account.png" alt="Search" /> <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
      </a>

    </div>
  </div>
  <!-- Hamburger Menu (Mobile) -->
<div class="hamburger-menu" id="hamburger-menu">
    <span></span>
    <span></span>
    <span></span>
</div>


  <!-- MENU (CENTERED) -->
<div class="nav-bar">
  <?php
  wp_nav_menu([
      'theme_location' => 'durranimenu',
      'container'      => false,
      'menu_class'     => 'main-menu',
      'fallback_cb'    => 'wp_page_menu', // fallback to show pages
  ]);
  ?>
</div>




</header>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger-menu');
    const navBar = document.querySelector('.nav-bar');

    hamburger.addEventListener('click', function() {
        navBar.classList.toggle('active');
        hamburger.classList.toggle('open');
    });
});
</script>
