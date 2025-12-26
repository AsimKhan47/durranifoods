<?php
defined('ABSPATH') || exit;
get_header('shop');
?>

<section class="custom-shop">
     <header class="shop-header">
        <h1>All <span>PRODUCTS</span></h1>
        
      </header>
  <div class="container product-page-container">
 <!-- Heading -->
     
    <!-- Categories Sidebar -->
    <aside class="product-categories">
      <h3 class="cat-title">CATEGORIES</h3>
      <ul>
        <?php
        wp_list_categories([
          'taxonomy'   => 'product_cat',
          'title_li'   => '',
          'hide_empty' => true,
        ]);
        ?>
      </ul>
    </aside>

    <!-- Products Area -->
    <div class="products-area">

     

      <?php if (woocommerce_product_loop()) : ?>
        <div class="products-grid">
          <?php while (have_posts()) : the_post(); ?>
            <?php wc_get_template_part('content', 'product'); ?>
          <?php endwhile; ?>
        </div>

        <?php woocommerce_pagination(); ?>
      <?php else : ?>
        <p>No products found</p>
      <?php endif; ?>

      <!-- Extra Sections -->
     

    </div>
  </div>
   <div class="extra-sections">
       <?php get_template_part('specialoffer'); ?>
        <?php get_template_part('trust'); ?>
        <?php get_template_part('faq'); ?>
      </div>
</section>

<?php get_footer('shop'); ?>
