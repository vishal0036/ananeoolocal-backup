<?php if (!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
} ?>
<?php

  use memberpress\courses\helpers as helpers,

      memberpress\courses\models as models;
?>

<div id="mpcs-lesson-navigation" class="mpcs-clearfix">
  <?php if (helpers\Lessons::has_previous_lesson($current_lesson_index)) : ?>
    <a id="previous_lesson_link" href="<?php echo esc_url(helpers\Lessons::previous_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::previous_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'previous-link-css')); ?>">
        <?php esc_html_e('Previous Lesson', 'memberpress-courses') ?>
    </a>
  <?php endif; ?>
  <?php if (helpers\Lessons::has_next_lesson($current_lesson_index, $lesson_nav_ids)) : ?>
    <a id="next_lesson_link" href="<?php echo esc_url(helpers\Lessons::next_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::next_lesson_link($current_lesson_index, $lesson_nav_ids)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
        <?php
        if (
            !is_user_logged_in() ||
            ( is_user_logged_in() &&
              models\UserProgress::has_completed_lesson($current_user->ID, $current_lesson->ID) )
        ) :
            esc_html_e('Next Lesson', 'memberpress-courses');
        else :
            esc_html_e('Complete Lesson', 'memberpress-courses');
        endif;
        ?>
    </a>
  <?php elseif (helpers\Lessons::has_next_section($current_section_index, $section_ids)) : ?>
    <a id="next_lesson_link" href="<?php echo esc_url(helpers\Lessons::next_section_link($current_section_index, $section_ids)); ?>" data-href="<?php echo esc_url(helpers\Lessons::next_section_link($current_section_index, $section_ids)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" data-section="<?php echo esc_attr($current_section->id); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
      <?php
        if (
            !is_user_logged_in() ||
            ( is_user_logged_in() &&
              models\UserProgress::has_completed_lesson($current_user->ID, $current_lesson->ID) )
        ) :
            esc_html_e('Next Section', 'memberpress-courses');
        else :
            esc_html_e('Complete Lesson', 'memberpress-courses');
        endif;
        ?>
    </a>
  <?php else : ?>
    <a id="next_lesson_link" href="<?php echo esc_url(get_permalink($current_course->ID)); ?>" data-href="<?php echo esc_url(get_permalink($current_course->ID)); ?>" data-value="<?php echo esc_attr($post->ID); ?>" data-section="<?php echo esc_attr($current_section->id); ?>" data-course="<?php echo esc_attr($current_course->ID); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'complete-link-css')); ?>">
      <?php
        if (
            !is_user_logged_in() ||
            ( is_user_logged_in() &&
              models\UserProgress::has_completed_lesson($current_user->ID, $current_lesson->ID) )
        ) :
            esc_html_e('Course Overview', 'memberpress-courses');
        else :
            esc_html_e('Complete Lesson', 'memberpress-courses');
        endif;
        ?>
    </a>
  <?php endif; ?>
</div>
<div style="clear: both;"></div>
