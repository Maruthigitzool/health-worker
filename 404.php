<?php get_header(); ?>

<div class="container content-area text-center">
  <h1 class="page-title"><?php _e('Page Not Found', 'mycustomtheme'); ?></h1>
  <p><?php _e('Sorry, the page you are looking for does not exist.', 'mycustomtheme'); ?></p>
  
  <div class="search-form-wrapper">
    <?php get_search_form(); ?>
  </div>

  <p><a href="<?php echo esc_url(home_url('/')); ?>" class="btn">
    <?php _e('Back to Home', 'mycustomtheme'); ?>
  </a></p>
</div>

<?php get_footer(); ?>
