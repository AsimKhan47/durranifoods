<section class="featured-products">
    <div class="container">

        <span class="section-label">FEATURED PRODUCTS</span>
        <h2 class="section-title">resh, top-rated products, ready to shopu</h2>

        <div class="featured-grid">
            <?php
            $args = [
                'post_type'      => 'product',
                'posts_per_page' => 8,
                'tax_query'      => [
                    [
                        'taxonomy' => 'product_visibility',
                        'field'    => 'term_taxonomy_id',
                        'terms'    => wc_get_product_visibility_term_ids()['featured'],
                    ],
                ],
            ];

            $loop = new WP_Query($args);

            if ($loop->have_posts()) :
                while ($loop->have_posts()) : $loop->the_post();
                    global $product;
            ?>
                    <div class="product-card">
                        <div class="product-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php woocommerce_template_loop_product_thumbnail(); ?>
                            </a>
                        </div>

                        <div class="product-content">
                            <h4 class="product-title"><?php the_title(); ?></h4>

                            <div class="product-meta">
                                <span class="product-price">
                                    <?php echo $product->get_price_html(); ?>
                                </span>

                                <div class="product-icons">
                                    <a href="#" class="icon cart"><img src="<?php echo get_template_directory_uri(); ?>/images/cart.png" alt="Search" /></a>
                                    <a href="#" class="icon wishlist"><img src="<?php echo get_template_directory_uri(); ?>/images/whishlist.png" alt="Search" /></a>
                                </div>
                            </div>

                            <p class="product-desc">
                                <?php echo wp_trim_words(get_the_excerpt(), 12); ?>
                            </p>
                        </div>
                    </div>
            <?php
                endwhile;
            else :
                echo '<p>No featured products found.</p>';
            endif;
            wp_reset_postdata();
            ?>
        </div>

        <div class="section-btn">
            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="explore-btn">
      Explore More
      <span><img src="<?php echo get_template_directory_uri(); ?>/images/Vector (16).png" class="drop" alt=""></span>
    </a>
        </div>

    </div>
</section>
