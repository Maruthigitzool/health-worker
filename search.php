<?php get_header(); ?>

<div class="container content-area">
  <h1 class="page-title">
    <?php printf(__('Search Results for: %s', 'mycustomtheme'), get_search_query()); ?>
  </h1>

  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <h2 class="entry-title">
          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="entry-summary">
          <?php the_excerpt(); ?>
        </div>
      </article>
    <?php endwhile; ?>

    <div class="pagination">
      <?php the_posts_navigation(); ?>
    </div>

  <?php else : ?>
    <p><?php _e('No results found. Please try another search.', 'mycustomtheme'); ?></p>
    <?php get_search_form(); ?>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
