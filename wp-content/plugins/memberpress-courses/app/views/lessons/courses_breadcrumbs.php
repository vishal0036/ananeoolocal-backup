<?php if (!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
} ?>
<?php

use memberpress\courses\helpers as helpers;

?>

<div class="mpcs-breadcrumbs">
  <!-- Current Course Link -->
  <span class="mpcs-breadcrumb">
    <a href="<?php echo esc_url(helpers\Lessons::course_link($current_course->ID)); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'breadcrumb-link-css')); ?>"><?php echo esc_html($current_course->post_title); ?></a>
  </span>
  <!-- Current Section Link -->
  <span class="mpcs-breadcrumb">
    <a href="<?php echo esc_url(helpers\Lessons::section_link($current_section->id)); ?>" class="<?php echo esc_attr(helpers\Options::val($options, 'breadcrumb-link-css')); ?>"><?php echo esc_html($current_section->title); ?></a>
  </span>
  <!-- Current Lesson -->
  <span class="mpcs-breadcrumb mpcs-active">
    <?php echo esc_html($current_lesson->post_title); ?>
  </span>
</div>
