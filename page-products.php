<?php
/* Template Name: Custom Products Page */
get_header();
?>

<section class="custom-products">
  <div class="container">
    <h1 class="section-title">Our Products</h1>
    <p class="section-subtitle">Premium quality products just for you</p>

    <div class="products-grid">

      <?php
      $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1
      );

      $loop = new WP_Query($args);

      if ($loop->have_posts()) :
        while ($loop->have_posts()) : $loop->the_post();
          global $product;
      ?>

        <div class="product-card">
          <a href="<?php the_permalink(); ?>">
            <?php echo $product->get_image(); ?>
            <h3><?php the_title(); ?></h3>
          </a>

          <span class="price"><?php echo $product->get_price_html(); ?></span>

          <?php woocommerce_template_loop_add_to_cart(); ?>
        </div>

      <?php
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No products found</p>';
      endif;
      ?>

    </div>
  </div>
</section>

<?php get_footer(); ?>
