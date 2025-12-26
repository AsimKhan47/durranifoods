<?php get_header(); ?>

<!-- Include Hero Section -->
<?php get_template_part('hero'); ?>
<?php get_template_part('section-categories'); ?>
<?php get_template_part('bestseller'); ?>
<?php get_template_part('trust'); ?>
<?php get_template_part('specialoffer'); ?>
<?php get_template_part('featuredProduct'); ?>
<?php get_template_part('faq'); ?>



<main class="site-content">
  <?php
  if (have_posts()) :
    while (have_posts()) : the_post();
      the_content();
    endwhile;
  endif;
  ?>
</main>

<?php get_footer(); ?>
