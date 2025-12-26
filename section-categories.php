<section class="categories-section">
  <div class="container">

    <span class="section-tag">CATEGORIES</span>
    <h2 class="section-title">Explore a wide range of everyday essentials</h2>

    <div class="categories-grid">

      <?php
      $categories = get_terms(array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => 7
      ));

      if (!empty($categories) && !is_wp_error($categories)) :
        foreach ($categories as $category) :

          $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
          $image = wp_get_attachment_url($thumbnail_id);
          $category_link = get_term_link($category);
      ?>

        <a href="<?php echo esc_url($category_link); ?>" class="category-card">
          <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($category->name); ?>">
          <h4><?php echo esc_html($category->name); ?></h4>
        </a>

      <?php
        endforeach;
      endif;
      ?>

    </div>

    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="explore-btn">
      Explore More
      <span><img src="<?php echo get_template_directory_uri(); ?>/images/Vector (16).png" class="drop" alt=""></span>
    </a>

  </div>
</section>
