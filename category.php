<?php get_header(); ?>

<div class="container content-area">
  <header class="page-header">
    <h1 class="page-title">
      <?php single_cat_title(__('Category: ', 'mycustomtheme')); ?>
    </h1>
    <?php if (category_description()) : ?>
      <div class="archive-description">
        <?php echo category_description(); ?>
      </div>
    <?php endif; ?>
  </header>

  <?php if (have_posts()) : ?>
    <div class="post-list">
      <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <h2 class="entry-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h2>
          <div class="entry-excerpt">
            <?php the_excerpt(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>

    <div class="pagination">
      <?php the_posts_pagination(); ?>
    </div>

  <?php else : ?>
    <p><?php _e('No posts found in this category.', 'mycustomtheme'); ?></p>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
