<?php

defined('ABSPATH') || exit;

use memberpress\courses as base;
use memberpress\courses\helpers as helpers;
use memberpress\courses\models as models;
use memberpress\courses\lib as lib;

// phpcs:disable WordPress.Security.NonceVerification.Recommended
$search          = isset($_GET['s']) ? \sanitize_text_field(\wp_unslash($_GET['s'])) : '';
$category        = isset($_GET['category']) ? \sanitize_text_field(\wp_unslash($_GET['category'])) : '';
$author          = isset($_GET['author']) ? \sanitize_text_field(\wp_unslash($_GET['author'])) : '';
$options         = \get_option('mpcs-options');
$progress_color  = implode(', ', helpers\Options::get_rgb($options, 'progress-color'));
$filter_base_url = home_url($wp->request);
$pos             = strpos($filter_base_url, '/page');
$courses_page    = get_home_url(null, helpers\Courses::get_permalink_base());
// phpcs:enable WordPress.Security.NonceVerification.Recommended

if ($pos > 0) {
    $filter_base_url = substr($filter_base_url, 0, $pos);
}
// Load header
echo helpers\Courses::get_classroom_header(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
<div class="entry entry-content" style="padding: 2em 0">
  <div class="container grid-xl">

    <div class="mpcs-course-filter columns">
      <div class="column col-sm-12">
        <div class="dropdown">
          <button type="button" id="categories-dropdown-button" class="btn btn-link dropdown-toggle" tabindex="0" data-toggle="dropdown" aria-haspopup="menu" aria-expanded="false">
            <?php esc_html_e('Category', 'memberpress-courses') ?>: <span></span><i class="mpcs-down-dir"></i>
          </button>
          <ul class="menu" role="menu" aria-labelledby="categories-dropdown-button">
            <?php
              $terms = get_terms('mpcs-course-categories'); // Get all terms of a taxonomy

              printf('<li><label for="mpcs-dropdown-category-search" class="screen-reader-text">%s</label><input type="text" id="mpcs-dropdown-category-search" class="form-input mpcs-dropdown-search" placeholder="%s"></li>', esc_html__('Search', 'memberpress-courses'), esc_html__('Search', 'memberpress-courses'));

              printf('<li class="%s"><a href="%s">%s</a></li>', $category == '' ? 'active' : '', esc_url(add_query_arg('category', '', $filter_base_url)), esc_html__('All', 'memberpress-courses'));
            foreach ($terms as $term) {
                printf('<li class="%s"><a href="%s">%s</a></li>', $category == $term->slug ? 'active' : '', esc_url(add_query_arg('category', $term->slug, $filter_base_url)), esc_html($term->name));
            }
            ?>
          </ul>
        </div>

        <div class="dropdown">
          <button id="authors-dropdown-button" class="btn btn-link dropdown-toggle" tabindex="0">
            <?php esc_html_e('Author', 'memberpress-courses') ?>: <span></span><i class="mpcs-down-dir"></i>
          </button>
          <!-- menu component -->
          <ul class="menu" role="menu" aria-labelledby="authors-dropdown-button">
            <?php
              $post_authors = models\Course::post_authors();

              printf('<li><label for="mpcs-dropdown-author-search" class="screen-reader-text">%s</label><input type="text" id="mpcs-dropdown-author-search" class="form-input mpcs-dropdown-search" placeholder="%s"></li>', esc_html__('Search', 'memberpress-courses'), esc_html__('Search', 'memberpress-courses'));

              printf('<li class="%s"><a href="%s">%s</a></li>', $author == '' ? 'active' : '', esc_url(add_query_arg('author', '', $filter_base_url)), esc_html__('All', 'memberpress-courses'));

            foreach ($post_authors as $post_author) {
                printf('<li class="%s"><a href="%s">%s</a></li>', $author == $post_author->user_login ? 'active' : '', esc_url(add_query_arg('author', $post_author->user_login, $filter_base_url)), esc_html(lib\Utils::get_full_name($post_author->ID)));
            }
            ?>
          </ul>
        </div>

        <div class="archives-authors-section">
          <ul>

          </ul>
        </div>


      </div>

      <div class="column col-sm-12">
        <form method="GET" class="" action="<?php echo esc_url($courses_page) ?>">
          <div class="input-group">
            <label for="mpcs-search" class="screen-reader-text"><?php esc_html_e('Find a course', 'memberpress-courses') ?></label>
            <input type="text" name="s" id="mpcs-search" class="form-input form-input-search" placeholder="<?php esc_attr_e('Find a course', 'memberpress-courses') ?>" value="<?php echo esc_attr($search); ?>">
            <button class="btn input-group-btn" aria-label="<?php esc_attr_e('Find a course', 'memberpress-courses') ?>"><i class="mpcs-search form-icon"></i></button>
          </div>
        </form>

      </div>
    </div>

    <div class="columns mpcs-cards">

      <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post(); // standard WordPress loop.
                $course           = new models\Course($post->ID);
                $progress         = $course->user_progress($current_user->ID);
                $course_is_locked = false;

                if (\MeprRule::is_locked($post) && helpers\Courses::is_course_archive()) {
                    $course_is_locked = true;
                }
                ?>

      <div class="column col-4 col-sm-12">
        <div class="card s-rounded">
          <div class="card-image">
                <?php if ($course_is_locked) { ?>
              <div class="locked-course-overlay">
                <i class="mpcs-icon mpcs-lock"></i>
              </div>
                <?php } ?>
            <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                <?php if (has_post_thumbnail()) :
                    the_post_thumbnail(apply_filters('mpcs_course_thumbnail_size', 'mpcs-course-thumbnail'), ['class' => 'img-responsive']);
                else : ?>
                <img src="<?php echo esc_url(base\IMAGES_URL . '/course-placeholder.png'); ?>" class="img-responsive" alt="<?php the_title_attribute(); ?>">
                <?php endif; ?>
            </a>
          </div>
          <div class="card-header">
            <div class="card-title">
              <h2 class="h5"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2>
            </div>
          </div>
          <div class="card-body">
                    <?php the_excerpt() ?>
          </div>
          <div class="card-footer">
            <span class="course-author">
                      <?php
                        $user_id    = get_the_author_meta('ID');
                        $user_data  = get_userdata($user_id);
                        $author_url = add_query_arg('author', $user_data->user_login, $filter_base_url);
                        // echo lib\Utils::get_avatar( $user_id, '30' );
                        // echo lib\Utils::get_full_name( $user_id );
                        ?>
              <a href="<?php echo esc_url($author_url); ?>"><?php echo wp_kses_post(lib\Utils::get_avatar($user_id, '30')) . esc_html(lib\Utils::get_full_name($user_id)); ?></a>
            </span>

            <!-- <span class="price float-right">$15.00/m</span> -->
                    <?php if (models\UserProgress::has_started_course(get_current_user_id(), $course->ID)) : ?>
              <div class="mpcs-progress-ring" data-value="<?php echo esc_attr($progress); ?>" data-color="<?php echo esc_attr($progress_color); ?>">
                <div class="inner">
                  <div class="stat"><?php echo esc_html($progress); ?></div>
                </div>
              </div>
                    <?php endif; ?>

          </div>
        </div>
      </div>

            <?php endwhile; // end of the loop. ?>
        <?php else : ?>
        <p><?php esc_html_e('No Course found', 'memberpress-courses') ?></p>
        <?php endif; // the end of end. ?>
    </div>

    <div class="pagination">
      <?php echo wp_kses_post(helpers\Courses::archive_navigation()); ?>
    </div>
  </div>
</div>

<?php
echo helpers\Courses::get_classroom_footer(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
