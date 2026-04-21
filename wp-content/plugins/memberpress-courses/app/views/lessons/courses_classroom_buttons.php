<?php if (!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
} ?>
<?php

  use memberpress\courses\helpers as helpers,

      memberpress\courses\models as models;

$drip_data = helpers\Drip::get_data($post->ID);
?>

<section class="navbar-section" id="mpcs-lesson-navigation">
  <?php if (helpers\Lessons::has_previous_lesson($current_lesson_index)) : ?>
    <a id="mpcs-classroom-previous-lesson-link" href="<?php echo esc_url(helpers\Lessons::previous_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::previous_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'previous-link-css')); ?>">
        <?php
        printf('<span class="hide-md"><i class="mpcs-left-big"></i> %s</span>', esc_html__('Previous Lesson', 'memberpress-courses'));
        printf('<span class="show-md"><i class="mpcs-left-big"></i> %s</span>', esc_html__('Previous', 'memberpress-courses'));
        ?>
    </a>
  <?php elseif (helpers\Lessons::has_previous_section($current_section_index)) : ?>
    <a id="mpcs-classroom-previous-lesson-link" href="<?php echo esc_url(helpers\Lessons::previous_section_link($current_section_index, $section_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::previous_section_link($current_section_index, $section_ids)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" data-section="<?php echo esc_attr($current_section->id); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
      <?php
        printf('<span class="show-md"><i class="mpcs-left-big"></i>%s</span>', esc_html__('Previous', 'memberpress-courses'));
        printf('<span class="hide-md"><i class="mpcs-left-big"></i>%s</span>', esc_html__('Previous Section', 'memberpress-courses'));
        ?>
    </a>
  <?php endif; ?>

  <?php if (helpers\Lessons::has_next_lesson($current_lesson_index, $lesson_nav_ids) && empty($drip_data)) : ?>
    <a id="mpcs-classroom-next-lesson-link" href="<?php echo esc_url(helpers\Lessons::next_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::next_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
        <?php
        if (
            !is_user_logged_in() ||
            ( is_user_logged_in() &&
              models\UserProgress::has_completed_lesson($current_user->ID, $current_lesson->ID) ) ||
              \MeprRule::is_locked($current_lesson)
        ) :
              printf('<span class="show-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Next', 'memberpress-courses'));
              printf('<span class="hide-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Next Lesson', 'memberpress-courses'));
        else :
            printf('<span class="hide-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Complete and Continue', 'memberpress-courses'));
            printf('<span class="show-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Complete', 'memberpress-courses'));
        endif;
        ?>
    </a>
  <?php elseif (helpers\Lessons::has_next_section($current_section_index, $section_ids)  && empty($drip_data)) : ?>
    <a id="mpcs-classroom-next-lesson-link" href="<?php echo esc_url(helpers\Lessons::next_section_link($current_section_index, $section_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::next_section_link($current_section_index, $section_ids)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" data-section="<?php echo esc_attr($current_section->id); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
      <?php
        if (
            !is_user_logged_in() ||
            ( is_user_logged_in() &&
              models\UserProgress::has_completed_lesson($current_user->ID, $current_lesson->ID) ) ||
              \MeprRule::is_locked($current_lesson)
        ) :
              printf('<span class="show-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Next', 'memberpress-courses'));
              printf('<span class="hide-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Next Section', 'memberpress-courses'));
        else :
            printf('<span class="hide-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Complete and Continue', 'memberpress-courses'));
            printf('<span class="show-md">%s <i class="mpcs-right-big"></i></span>', esc_html__('Complete', 'memberpress-courses'));
        endif;
        ?>
    </a>
  <?php else : ?>
    <a id="mpcs-classroom-next-lesson-link" href="<?php echo esc_url(get_permalink($current_course->ID)); ?>" data-href="<?php echo esc_url(get_permalink($current_course->ID)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" data-section="<?php echo esc_attr($current_section->id); ?>" data-course="<?php echo esc_attr($current_course->ID); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
      <?php
        if (
            !is_user_logged_in() || !empty($drip_data) ||
            ( is_user_logged_in() &&
              models\UserProgress::has_completed_lesson($current_user->ID, $current_lesson->ID) ) ||
              \MeprRule::is_locked($current_lesson)
        ) :
            esc_html_e('Course Overview', 'memberpress-courses');
        else :
            printf('<span>%s <i class="mpcs-right-big"></i></span>', esc_html__('Complete Lesson', 'memberpress-courses'));
        endif;
        ?>
    </a>
  <?php endif; ?>
  <button class="btn sidebar-open show-sm" aria-label="<?php esc_html_e('Toggle sidebar', 'memberpress-courses'); ?>">
    <i class="mpcs-th-list"></i>
  </button>
</section>
