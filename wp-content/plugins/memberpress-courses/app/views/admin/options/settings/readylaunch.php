<?php if (!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
} ?>
 <tr data-template="courses">
  <td>
    <label class="switch">
      <input type="checkbox" id="mpcs_options_classroom_mode" name="mpcs-options[classroom-mode]" value="1" class="mepr-template-enablers" data-modal-target="mepr-courses-modal" <?php checked($classroom_mode, true); ?>>
      <span class="slider round"></span>
    </label>
  </td>

  <td>
    <label for="mpcs_options_classroom_mode"><?php esc_html_e('Courses', 'memberpress-courses'); ?></label>
  </td>
  <td class="mepr-customize-cell" style="display: none;">
    <button class="link mepr-customize-btn" type="button" data-modal-target="mepr-courses-modal">
      <?php esc_html_e('Customize', 'memberpress-courses'); ?>
    </button>
    <a href="#0"></a>
  </td>
</tr>
