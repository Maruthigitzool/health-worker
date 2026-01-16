<?php get_header(); ?>

<div class="container my-5">
  <div class="row">
    <div class="col-lg-8 mx-auto">

      <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class('mb-4 pb-4 border-bottom'); ?>>
            
            <h2 class="entry-title h4">
              <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                <?php the_title(); ?>
              </a>
            </h2>
            
            <div class="entry-meta small text-muted mb-2">
              <?php echo get_the_date(); ?> | <?php the_author_posts_link(); ?>
            </div>
            
            <div class="entry-content">
              <?php the_excerpt(); ?>
            </div>

            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm mt-2">
              <?php _e('Read More', 'ihaworker'); ?>
            </a>
            
          </article>
        <?php endwhile; ?>

        <div class="d-flex justify-content-between mt-4">
          <div><?php previous_posts_link('&laquo; Newer Posts'); ?></div>
          <div><?php next_posts_link('Older Posts &raquo;'); ?></div>
        </div>

      <?php else : ?>
        <div class="alert alert-warning">
          <?php _e('No posts found.', 'ihaworker'); ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php get_footer(); ?>
