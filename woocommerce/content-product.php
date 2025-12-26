<?php
defined('ABSPATH') || exit;
global $product;
?>

<div class="product-card">

  <!-- IMAGE -->
  <div class="product-thumb">
    <a href="<?php the_permalink(); ?>">
      <?php echo $product->get_image(); ?>
    </a>
  </div>

  <!-- INFO -->
  <div class="product-info">

    <!-- TITLE -->
    <h3 class="product-title"><?php the_title(); ?></h3>

    <!-- PRICE + ICONS (BEFORE DESC) -->
    <div class="price-actions">
      <span class="product-price">
        <?php echo $product->get_price_html(); ?>
      </span>

      <div class="icons">
        <span class="cart-icon"><img src="<?php echo get_template_directory_uri(); ?>/images/cart.png" alt="Search" /></span>
        <span class="wishlist"><img src="<?php echo get_template_directory_uri(); ?>/images/whishlist.png" alt="Search" /></span>
      </div>
    </div>

    <!-- DESCRIPTION -->
    <p class="product-desc">
      <?php echo wp_trim_words(get_the_excerpt(), 12); ?>
    </p>




  </div>

</div>
