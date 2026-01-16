<?php get_header(); ?>

<div class="container content-area">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      
      <header class="entry-header">
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <p class="entry-meta">
          <?php _e('Posted on', 'mycustomtheme'); ?> 
          <?php echo get_the_date(); ?> 
          <?php _e('by', 'mycustomtheme'); ?> 
          <?php the_author_posts_link(); ?>
        </p>
      </header>

      <div class="entry-content">
        <?php the_content(); ?>
      </div>

      <footer class="entry-footer">
        <p class="post-categories">
          <?php _e('Categories:', 'mycustomtheme'); ?> <?php the_category(', '); ?>
        </p>
        <p class="post-tags">
          <?php the_tags(__('Tags: ', 'mycustomtheme'), ', '); ?>
        </p>
      </footer>
    </article>

    <div class="post-navigation">
      <div class="nav-previous"><?php previous_post_link('%link', '&larr; %title'); ?></div>
      <div class="nav-next"><?php next_post_link('%link', '%title &rarr;'); ?></div>
    </div>

    <?php comments_template(); ?>

  <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>
