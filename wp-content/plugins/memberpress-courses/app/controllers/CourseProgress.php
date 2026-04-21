<?php

namespace memberpress\courses\controllers;

if (!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
}

use memberpress\courses as base;
use memberpress\courses\lib as lib;
use memberpress\courses\models as models;
use memberpress\courses\helpers as helpers;

class CourseProgress extends lib\BaseCtrl
{
    public function load_hooks()
    {

        if (!defined('MPCA_EDITION')) {
            return;
        }

        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts'], 100);
        add_action('mpca-sub-accounts-links', [$this, 'mpca_sub_account_links'], 20, 3);
        add_action('wp_footer', [$this, 'mpca_sub_account_wp_footer'], 20, 3);
        add_action('wp_ajax_nopriv_mpcs_ca_view_course_progress', [$this, 'mpcs_ca_view_course_progress'], 20, 3);
        add_action('wp_ajax_mpcs_ca_view_course_progress', [$this, 'mpcs_ca_view_course_progress'], 20, 3);
        if (isset($_GET['course'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            add_filter('mepr_admin_members_cols', [$this, 'customize_admin_members_cols']);
            add_filter('mepr_members_list_table_row', [$this, 'customize_admin_members_table_content'], 10, 4);
        }
    }

    function mpca_sub_account_links($mepr_current_user, $ca, $sa)
    {
        echo '<button type="button" data-ca="' . esc_attr($ca->id) . '" data-sa="' . esc_attr($sa->ID) . '" class="mpca-course-sub-account-progress mpca-sub-accounts-button mpca-sub-accounts-button-light">' . esc_html__('Course Progress', 'memberpress-courses') . '</button>';
    }

    function mpcs_ca_view_course_progress()
    {

        check_ajax_referer('ca_course_progress', 'nonce');

        if (! is_user_logged_in()) {
            esc_html_e('Your session has timedout. Please login.', 'memberpress-courses');
            exit;
        }

        if (! class_exists('\MPCA_Corporate_Account')) {
            esc_html_e('Oops! Unable to complete the request.', 'memberpress-courses');
            exit;
        }

        $ca = isset($_POST['ca']) ? intval(\wp_unslash($_POST['ca'])) : 0;
        $sa = isset($_POST['sa']) ? intval(\wp_unslash($_POST['sa'])) : 0;

        $mpca    = new \MPCA_Corporate_Account($ca);
        $user    = new \MeprUser($sa) ;
        $mpca_id = (int) \get_user_meta($sa, 'mpca_corporate_account_id', true);

        if ($mpca->current_user_has_access() && $mpca_id === $ca) {  // check if ca and sa user is valid.
            $my_courses = [];

            $course_posts = \get_posts([
                'post_type'   => models\Course::$cpt,
                'post_status' => 'publish',
                'numberposts' => -1,
            ]);
            foreach ($course_posts as $course) {
                if (!\MeprRule::is_locked_for_user($user, $course)) {
                    $my_courses[] = new models\Course($course->ID);
                }
            }

            \MeprView::render('/account/ca/courses_progress', get_defined_vars());
        } else {
            esc_html_e('Invalid request.', 'memberpress-courses');
        }

        exit;
    }

    /**
     * Enqueue scripts
     *
     * @return void
     */
    public function enqueue_scripts()
    {
        if (isset($_GET['ca']) && isset($_GET['action']) && $_GET['action'] == 'manage_sub_accounts') { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            \wp_enqueue_style('mpcs-progress', base\CSS_URL . '/progress.css', [], base\VERSION);
            \wp_enqueue_style('ca-course-progress', base\CSS_URL . '/ca-course-progress.css', [], base\VERSION);
            \wp_enqueue_script('ca-course-progress-js', base\JS_URL . '/ca-course-progress.js', ['jquery'], base\VERSION, true);
            \wp_localize_script(
                'ca-course-progress-js',
                'mpca_progress',
                [
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'nonce'   => wp_create_nonce('ca_course_progress'),
                ]
            );
        }
    }

    /**
     * WP Fotoer
     *
     * @return void
     */
    public function mpca_sub_account_wp_footer()
    {
        if (isset($_GET['ca']) && isset($_GET['action']) && $_GET['action'] == 'manage_sub_accounts') { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            echo '<div id="course-progress-modal" class="course-progress-modal"><div class="course-progress-modal-content"><button class="course-progress-close-button" aria-label="' . esc_attr__('Close Course Progress', 'memberpress-courses') . '"><img src="' . esc_url(base\IMAGES_URL) . '/icon-close.png" alt="x"></button><span id="mpca-subaccount-progress"></div></div>';
        }
    }

    function customize_admin_members_cols($cols)
    {
        $cols['col_course_progress'] = __('Course Progress', 'memberpress-courses');

        return $cols;
    }

    public function customize_admin_members_table_content($attributes, $rec, $column_name, $column_display_name)
    {
        if ($column_name === 'col_course_progress') {
            $course_id = isset($_GET['course']) ? intval(\wp_unslash($_GET['course'])) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $course    = new models\Course($course_id);
            $user      = get_user_by('login', $rec->username);
            $progress  = $course->user_progress($user->ID);
            ?>
      <style>
        .course-progress {
          background-color: #ffffff; }

        .form-table .course-progress {
          width: 250px; }

        .course-progress .user-progress {
          text-align: center;
          white-space: nowrap;
          background-color: #4caf50;
          height: 100%;
          display: block;
          width: 0%; }
      </style>
      <td <?php echo wp_kses_post($attributes); ?>>
        <div class="course-progress">
          <div class="user-progress" data-value="<?php echo esc_attr($progress); ?>" style="width: <?php echo esc_attr($progress); ?>%;"><?php echo esc_html($progress); ?>%</div>
        </div>
      </td>
            <?php
        }
    }
}
