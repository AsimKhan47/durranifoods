<section class="best-sellers">
    <div class="container">

        <!-- TOP TEXT -->
        <span class="section-label">BEST SELLERS</span>
        <h2 class="section-title">
            Most loved products, chosen by our customers
        </h2>

        <!-- PRODUCTS -->
        <div class="best-seller-grid">
            <?php
            $args = [
                'post_type'      => 'product',
                'posts_per_page' => 4,
                'meta_key'       => 'total_sales',
                'orderby'        => 'meta_value_num',
            ];

            $loop = new WP_Query($args);

            while ($loop->have_posts()) : $loop->the_post();
                global $product;
            ?>
                <div class="product-card">

                    <!-- IMAGE -->
                    <div class="product-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php woocommerce_template_loop_product_thumbnail(); ?>
                        </a>
                    </div>

                    <!-- CONTENT -->
                    <div class="product-content">
                        <h4 class="product-title"><?php the_title(); ?></h4>

                        <!-- PRICE + ICONS -->
                        <div class="product-meta">
                            <span class="product-price">
                                <?php echo $product->get_price_html(); ?>
                            </span>

                            <div class="product-icons">
                                 <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="icon-btn">
        <img src="<?php echo get_template_directory_uri(); ?>/images/cart.png" alt="Search" />
      </a>
                                <a href="#" ><img src="<?php echo get_template_directory_uri(); ?>/images/whishlist.png" alt="Search" /></a>
                            </div>
                        </div>

                        <!-- DESCRIPTION -->
                        <p class="product-desc">
                            <?php echo wp_trim_words(get_the_excerpt(), 12); ?>
                        </p>
                    </div>

                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

    </div>
</section>