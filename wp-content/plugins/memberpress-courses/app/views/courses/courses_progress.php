<?php

defined('ABSPATH') || exit;

?>
<div class="mpcs-progress-bar" id="progress">
    <span class="mpcs-progress-bar-title">
    <?php
        // Translators: %d: progress percentage.
        echo esc_html(sprintf(__('Course Progress: %d%%', 'memberpress-courses'), $progress));
    ?>
    </span>
    <div
        class="course-progress-bar-main"
        role="progressbar"
        aria-valuenow="<?php echo esc_attr($progress); ?>"
        aria-label="<?php
            // Translators: %d: progress percentage.
            echo esc_attr(sprintf(__('Course Progress: %d%%', 'memberpress-courses'), $progress));
        ?>"
    >
        <span style="width:<?php echo esc_attr($progress); ?>%"></span>
    </div>
</div>
