<?php
if (!defined('ABSPATH')) exit;
$current_language_id = '';
if (isset($_GET['lang'])) {
  $current_language_id = sanitize_text_field(wp_unslash($_GET['lang']));
}
$shop_id = '';
if (isset($_GET['shop_id'])) {
  $shop_id = sanitize_text_field(wp_unslash($_GET['shop_id']));
}
$shopid = sanitize_text_field(get_option('accessibility_shopid'));
$token = get_option('accessibility_tokken');
$accessibility_url = get_option('accessibility_url');
$data = array('shopid' => $shopid, 'language_translation_id' => $current_language_id);
$content = $this->api->call('/NewGetShopData', $data, 'get');
$content = is_array($content) ? $content : [];
$content['data'] = is_array($content['data'] ?? null) ? $content['data'] : [];
$content['data']['language_translations_data'] = is_array($content['data']['language_translations_data'] ?? null) ? $content['data']['language_translations_data'] : [];
$content['data'] = wp_parse_args($content['data'], [
  'plan' => '',
  'language_translations_data' => [],
]);
$language_translation_defaults = [
  'language_name' => '',
  'is_default' => 0,
  'is_visible' => 0,
  'keyboard_nav' => '',
  'cursor' => '',
  'big_cursor' => '',
  'reading_guide' => '',
  'search' => '',
  'high_saturation' => '',
  'low_saturation' => '',
  'desaturate' => '',
  'invert_colors' => '',
  'contrast' => '',
  'dark_contrast' => '',
  'light_contrast' => '',
  'bigger_text' => '',
  'highlight_links' => '',
  'word_spacing' => '',
  'letter_spacing' => '',
  'line_height' => '',
  'alignment' => '',
  'left_alignment' => '',
  'right_alignment' => '',
  'center' => '',
  'readable_fonts' => '',
  'reading_mask' => '',
  'highlight_titles' => '',
  'text_magnifier' => '',
  'image_alt_tooltip' => '',
  'text_colors' => '',
  'title_colors' => '',
  'background_colors' => '',
  'smart_contrast' => '',
  'mute_sounds' => '',
  'content_scaling' => '',
  'gif_hide' => '',
  'read_mode' => '',
  'useful_links' => '',
  'highlight_hover' => '',
  'highlight_focus' => '',
  'bigblack_cursor' => '',
  'profile_settings' => '',
  'blind_profile' => '',
  'elderly_profile' => '',
  'motor_impaired_profile' => '',
  'visually_impaired_profile' => '',
  'color_blind_profile' => '',
  'dyslexia_profile' => '',
  'cognitive_and_learning_profile' => '',
  'seizure_safe_profile' => '',
  'ADHD_profile' => '',
  'voicecommands' => '',
  'talk_and_type' => '',
  'color_blind' => '',
  'virtual_keyboard' => '',
  'filter_content' => '',
  'image_hide' => '',
  'video_hide' => '',
  'stop_animation' => '',
  'text_speech' => '',
  'accessibility_assistant' => '',
  'reset_all' => '',
  'statement' => '',
  'hide_interface' => '',
  'cancel' => '',
  'default' => '',
];
$content['data']['language_translations_data'] = wp_parse_args($content['data']['language_translations_data'], $language_translation_defaults);
$current_plan = $content['data']['plan'];

if (isset($_POST['btnAdd'])) {


  if (!isset($_POST['accessibility_lang_nonce']) || !wp_verify_nonce(wp_unslash(sanitize_key($_POST['accessibility_lang_nonce'])), 'accessibility_lang_nonce')) {

    print esc_html__('Sorry, You can not update....', 'accessibility-assistant');
    exit;
  } else {
    $widget_enable = 0;
    $keyboard_nav = $cursor = $big_cursor = $reading_guide = $search = $high_saturation = $low_saturation = $desaturate = $contrast = $invert_contrast = $dark_contrast = $light_contrast = $bigger_text = $highlight_links = $word_spacing = $letter_spacing = $line_height = $alignment = $left_alignment = $right_alignment = $center = $readable_fonts = $reading_mask = $highlight_titles = $text_enhancer = $image_alt_tooltip = $text_colors = $title_colors = $background_colors = $mute_sounds = $content_scaling = $gif_hide = $read_mode = $useful_links = $highlight_hover = $highlight_focus = $bigblack_cursor = $profile_settings = $blind_profile = $elderly_profile = $motor_impaired_profile = $visually_impaired_profile = $color_blind_profile = $dyslexia_profile = $cognitive_and_learning_profile = $seizure_safe_profile = $ADHD_profile = $voicecommands = $talk_and_type = $color_blind = $virtual_keyboard = $filter_content = $image_hide = $video_hide = $stop_animation = $text_speech = $accessibility_assistant = $reset_all = $statement = $hide_interface = $cancel = $default = "";
    $error = array();

    if (isset($_POST['keyboard_nav'])) {
      $keyboard_nav = sanitize_text_field(wp_unslash($_POST['keyboard_nav']));
      if (empty($keyboard_nav)) {
        $error[] = esc_html__("Keyboard should not be empty.", 'accessibility-assistant');
      }
    }
    if (isset($_POST['cursor'])) {
      $cursor = sanitize_text_field(wp_unslash($_POST['cursor']));
      if (empty($cursor)) {
        $error[] = esc_html__("Cursor should not be empty.", 'accessibility-assistant');
      }
    }
    if (isset($_POST['big_cursor'])) {
      $big_cursor = sanitize_text_field(wp_unslash($_POST['big_cursor']));
      if (empty($big_cursor)) {
        $error[] = esc_html__("Big Cursor should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['reading_guide'])) {
      $reading_guide = sanitize_text_field(wp_unslash($_POST['reading_guide']));
      if (empty($reading_guide)) {
        $error[] = esc_html__("Reading Guide Color should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['search'])) {
      $search = sanitize_text_field(wp_unslash($_POST['search']));
      if (empty($search)) {
        $error[] = esc_html__("Search should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['high_saturation'])) {
      $high_saturation = sanitize_text_field(wp_unslash($_POST['high_saturation']));
      if (empty($high_saturation)) {
        $error[] = esc_html__("High saturation should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['low_saturation'])) {
      $low_saturation = sanitize_text_field(wp_unslash($_POST['low_saturation']));
      if (empty($low_saturation)) {
        $error[] = esc_html__("Low saturation should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['desaturate'])) {
      $desaturate = sanitize_text_field(wp_unslash($_POST['desaturate']));
      if (empty($desaturate)) {
        $error[] = esc_html__("Desaturate should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['invert_colors'])) {
      $invert_contrast = sanitize_text_field(wp_unslash($_POST['invert_colors']));
      if (empty($invert_contrast)) {
        $error[] = esc_html__("Invert Colors should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['contrast'])) {
      $contrast = sanitize_text_field(wp_unslash($_POST['contrast']));
      if (empty($contrast)) {
        $error[] = esc_html__("Contrast should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['dark_contrast'])) {
      $dark_contrast = sanitize_text_field(wp_unslash($_POST['dark_contrast']));
      if (empty($dark_contrast)) {
        $error[] = esc_html__("Dark Contrast should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['light_contrast'])) {
      $light_contrast = sanitize_text_field(wp_unslash($_POST['light_contrast']));
      if (empty($light_contrast)) {
        $error[] = esc_html__("Light Contrast should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['bigger_text'])) {
      $bigger_text = sanitize_text_field(wp_unslash($_POST['bigger_text']));
      if (empty($bigger_text)) {
        $error[] = esc_html__("Bigger Text should not be empty.", 'accessibility-assistant');
      }
    }


    if (isset($_POST['highlight_links'])) {
      $highlight_links = sanitize_text_field(wp_unslash($_POST['highlight_links']));
      if (empty($highlight_links)) {
        $error[] = esc_html__("Highlight Links should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['word_spacing'])) {
      $word_spacing = sanitize_text_field(wp_unslash($_POST['word_spacing']));
      if (empty($word_spacing)) {
        $error[] = esc_html__("Word Spacing should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['letter_spacing'])) {
      $letter_spacing = sanitize_text_field(wp_unslash($_POST['letter_spacing']));
      if (empty($letter_spacing)) {
        $error[] = esc_html__("Letter Spacing should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['line_height'])) {
      $line_height = sanitize_text_field(wp_unslash($_POST['line_height']));
      if (empty($line_height)) {
        $error[] = esc_html__("Line Height should not be empty.", 'accessibility-assistant');
      }
    }
    if (isset($_POST['alignment'])) {
      $alignment = sanitize_text_field(wp_unslash($_POST['alignment']));
      if (empty($alignment)) {
        $error[] = esc_html__("Alignment should not be empty.", 'accessibility-assistant');
      }
    }
    if (isset($_POST['left_alignment'])) {
      $left_alignment = sanitize_text_field(wp_unslash($_POST['left_alignment']));
      if (empty($left_alignment)) {
        $error[] = esc_html__("Left Alignment should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['right_alignment'])) {
      $right_alignment = sanitize_text_field(wp_unslash($_POST['right_alignment']));
      if (empty($right_alignment)) {
        $error[] = esc_html__("Alignment should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['center'])) {
      $center = sanitize_text_field(wp_unslash($_POST['center']));
      if (empty($center)) {
        $error[] = esc_html__("Center should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['readable_fonts'])) {
      $readable_fonts = sanitize_text_field(wp_unslash($_POST['readable_fonts']));
      if (empty($readable_fonts)) {
        $error[] = esc_html__("Readable Fonts should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['reading_mask'])) {
      $reading_mask = sanitize_text_field(wp_unslash($_POST['reading_mask']));
      if (empty($reading_mask)) {
        $error[] = esc_html__("Reading Mask should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['highlight_titles'])) {
      $highlight_titles = sanitize_text_field(wp_unslash($_POST['highlight_titles']));
      if (empty($highlight_titles)) {
        $error[] = esc_html__("Highlight Titles should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['text_magnifier'])) {
      $text_enhancer = sanitize_text_field(wp_unslash($_POST['text_magnifier']));
      if (empty($text_enhancer)) {
        $error[] = esc_html__("Text Enhancer should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['image_alt_tooltip'])) {
      $image_alt_tooltip = sanitize_text_field(wp_unslash($_POST['image_alt_tooltip']));
      if (empty($image_alt_tooltip)) {
        $error[] = esc_html__("Image Alt Tooltip should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['text_colors'])) {
      $text_colors = sanitize_text_field(wp_unslash($_POST['text_colors']));
      if (empty($text_colors)) {
        $error[] = esc_html__("Text Colors should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['title_colors'])) {
      $title_colors = sanitize_text_field(wp_unslash($_POST['title_colors']));
      if (empty($title_colors)) {
        $error[] = esc_html__("Title Colors should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['background_colors'])) {
      $background_colors = sanitize_text_field(wp_unslash($_POST['background_colors']));
      if (empty($background_colors)) {
        $error[] = esc_html__("Background Colors should not be empty.", 'accessibility-assistant');
      }
    }

    // if (isset($_POST['smart_contrast'])) {
    //   $smart_contrast = sanitize_text_field(wp_unslash($_POST['smart_contrast']));
    //   if (empty($smart_contrast)) {
    //     $error[] = esc_html__("Smart Contrast should not be empty.", 'accessibility-assistant');
    //   }
    // }

    if (isset($_POST['mute_sounds'])) {
      $mute_sounds = sanitize_text_field(wp_unslash($_POST['mute_sounds']));
      if (empty($mute_sounds)) {
        $error[] = esc_html__("Mute Sounds should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['content_scaling'])) {
      $content_scaling = sanitize_text_field(wp_unslash($_POST['content_scaling']));
      if (empty($content_scaling)) {
        $error[] = esc_html__("Content Scaling should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['gif_hide'])) {
      $gif_hide = sanitize_text_field(wp_unslash($_POST['gif_hide']));
      if (empty($gif_hide)) {
        $error[] = esc_html__("GIF Hide should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['read_mode'])) {
      $read_mode = sanitize_text_field(wp_unslash($_POST['read_mode']));
      if (empty($read_mode)) {
        $error[] = esc_html__("Read Mode should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['useful_links'])) {
      $useful_links = sanitize_text_field(wp_unslash($_POST['useful_links']));
      if (empty($useful_links)) {
        $error[] = esc_html__("Useful Links should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['highlight_hover'])) {
      $highlight_hover = sanitize_text_field(wp_unslash($_POST['highlight_hover']));
      if (empty($highlight_hover)) {
        $error[] = esc_html__("Highlight Hover should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['highlight_focus'])) {
      $highlight_focus = sanitize_text_field(wp_unslash($_POST['highlight_focus']));
      if (empty($highlight_focus)) {
        $error[] = esc_html__("Highlight Focus should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['bigblack_cursor'])) {
      $bigblack_cursor = sanitize_text_field(wp_unslash($_POST['bigblack_cursor']));
      if (empty($bigblack_cursor)) {
        $error[] = esc_html__("Big Black Cursor should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['profile_settings'])) {
      $profile_settings = sanitize_text_field(wp_unslash($_POST['profile_settings']));
      if (empty($profile_settings)) {
        $error[] = esc_html__("Profile Settings should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['blind_profile'])) {
      $blind_profile = sanitize_text_field(wp_unslash($_POST['blind_profile']));
      if (empty($blind_profile)) {
        $error[] = esc_html__("Blind should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['elderly_profile'])) {
      $elderly_profile = sanitize_text_field(wp_unslash($_POST['elderly_profile']));
      if (empty($elderly_profile)) {
        $error[] = esc_html__("Elderly should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['motor_impaired_profile'])) {
      $motor_impaired_profile = sanitize_text_field(wp_unslash($_POST['motor_impaired_profile']));
      if (empty($motor_impaired_profile)) {
        $error[] = esc_html__("Motor Impaired should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['visually_impaired_profile'])) {
      $visually_impaired_profile = sanitize_text_field(wp_unslash($_POST['visually_impaired_profile']));
      if (empty($visually_impaired_profile)) {
        $error[] = esc_html__("Visually Impaired should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['color_blind_profile'])) {
      $color_blind_profile = sanitize_text_field(wp_unslash($_POST['color_blind_profile']));
      if (empty($color_blind_profile)) {
        $error[] = esc_html__("Color Blind should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['dyslexia_profile'])) {
      $dyslexia_profile = sanitize_text_field(wp_unslash($_POST['dyslexia_profile']));
      if (empty($dyslexia_profile)) {
        $error[] = esc_html__("Dyslexia should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['cognitive_and_learning_profile'])) {
      $cognitive_and_learning_profile = sanitize_text_field(wp_unslash($_POST['cognitive_and_learning_profile']));
      if (empty($cognitive_and_learning_profile)) {
        $error[] = esc_html__("Cognitive and Learning should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['seizure_safe_profile'])) {
      $seizure_safe_profile = sanitize_text_field(wp_unslash($_POST['seizure_safe_profile']));
      if (empty($seizure_safe_profile)) {
        $error[] = esc_html__("Seizure Safe should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['ADHD_profile'])) {
      $ADHD_profile = sanitize_text_field(wp_unslash($_POST['ADHD_profile']));
      if (empty($ADHD_profile)) {
        $error[] = esc_html__("ADHD should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['voicecommands'])) {
      $voicecommands = sanitize_text_field(wp_unslash($_POST['voicecommands']));
      if (empty($voicecommands)) {
        $error[] = esc_html__("Voice Commands should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['talk_and_type'])) {
      $talk_and_type = sanitize_text_field(wp_unslash($_POST['talk_and_type']));
      if (empty($talk_and_type)) {
        $error[] = esc_html__("Talk and Type should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['color_blind'])) {
      $color_blind = sanitize_text_field(wp_unslash($_POST['color_blind']));
      if (empty($color_blind)) {
        $error[] = esc_html__("Color Blind should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['image_hide'])) {
      $image_hide = sanitize_text_field(wp_unslash($_POST['image_hide']));
      if (empty($image_hide)) {
        $error[] = esc_html__("Image Hide should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['video_hide'])) {
      $video_hide = sanitize_text_field(wp_unslash($_POST['video_hide']));
      if (empty($video_hide)) {
        $error[] = esc_html__("Video Hide should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['stop_animation'])) {
      $stop_animation = sanitize_text_field(wp_unslash($_POST['stop_animation']));
      if (empty($stop_animation)) {
        $error[] = esc_html__("Stop Animation should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['text_speech'])) {
      $text_speech = sanitize_text_field(wp_unslash($_POST['text_speech']));
      if (empty($text_speech)) {
        $error[] = esc_html__("Text Speech should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['accessibility_assistant'])) {
      $accessibility_assistant = sanitize_text_field(wp_unslash($_POST['accessibility_assistant']));
      if (empty($accessibility_assistant)) {
        $error[] = esc_html__("Accessibility Assistant should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['reset_all'])) {
      $reset_all = sanitize_text_field(wp_unslash($_POST['reset_all']));
      if (empty($reset_all)) {
        $error[] = esc_html__("Reset All should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['statement'])) {
      $statement = sanitize_text_field(wp_unslash($_POST['statement']));
      if (empty($statement)) {
        $error[] = esc_html__("Statement should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['hide_interface'])) {
      $hide_interface = sanitize_text_field(wp_unslash($_POST['hide_interface']));
      if (empty($hide_interface)) {
        $error[] = esc_html__("Hide Interface should not be empty.", 'accessibility-assistant');
      }
    }
    if (isset($_POST['cancel'])) {
      $cancel = sanitize_text_field(wp_unslash($_POST['cancel']));
      if (empty($cancel)) {
        $error[] = esc_html__("Cancel should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['default'])) {
      $default = sanitize_text_field(wp_unslash($_POST['default']));
      if (empty($default)) {
        $error[] = esc_html__("Default should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['virtual_keyboard'])) {
      $virtual_keyboard = sanitize_text_field(wp_unslash($_POST['virtual_keyboard']));
      if (empty($virtual_keyboard)) {
        $error[] = esc_html__("Virtual Keyboard should not be empty.", 'accessibility-assistant');
      }
    }

    if (isset($_POST['filter_content'])) {
      $filter_content = sanitize_text_field(wp_unslash($_POST['filter_content']));
      if (empty($filter_content)) {
        $error[] = esc_html__("Filter Content should not be empty.", 'accessibility-assistant');
      }
    }

    $visible_lang_switcher = "off";
    if (isset($_POST['visible_lang_switcher'])) {
      $widget_enable = sanitize_text_field(wp_unslash($_POST['visible_lang_switcher']));
      if ($widget_enable == "on") {
        $visible_lang_switcher = "on";
      }
    }

    $default_language_switcher = "off";
    if (isset($_POST['default_language_switcher'])) {
      $widget_enable = sanitize_text_field(wp_unslash($_POST['default_language_switcher']));
      if ($widget_enable == "on") {
        $default_language_switcher = "on";
      }
    }

    // print_r($error);
    if (empty($error)) {
      $send_data = array(
        'language_id' => $current_language_id,
        'shop_id' => $shop_id,
        'is_default' => $default_language_switcher,
        'is_visible' => $visible_lang_switcher,
        'keyboard_nav' => $keyboard_nav,
        'big_cursor' => $big_cursor,
        'reading_guide' => $reading_guide,
        'search' => $search,
        'high_saturation' => $high_saturation,
        'low_saturation' => $low_saturation,
        'desaturate' => $desaturate,
        'invert_colors' => $invert_contrast,
        'dark_contrast' => $dark_contrast,
        'light_contrast' => $light_contrast,
        'bigger_text' => $bigger_text,
        'highlight_links' => $highlight_links,
        'word_spacing' => $word_spacing,
        'letter_spacing' => $letter_spacing,
        'line_height' => $line_height,
        'alignment' => $alignment,
        'left_alignment' => $left_alignment,
        'right_alignment' => $right_alignment,
        'center' => $center,
        'readable_fonts' => $readable_fonts,
        'reading_mask' => $reading_mask,
        'highlight_titles' => $highlight_titles,
        'text_magnifier' => $text_enhancer,
        'image_alt_tooltip' => $image_alt_tooltip,
        'text_colors'           => $text_colors,
        'title_colors'          => $title_colors,
        'background_colors'     => $background_colors,
        //'smart_contrast'        => $smart_contrast,
        'mute_sounds'           => $mute_sounds,
        'content_scaling'       => $content_scaling,
        'gif_hide'              => $gif_hide,
        'read_mode'             => $read_mode,
        'useful_links'          => $useful_links,
        'highlight_hover'       => $highlight_hover,
        'highlight_focus'       => $highlight_focus,
        'bigblack_cursor'       => $bigblack_cursor,
        'profile_settings'      => $profile_settings,
        'voicecommands'         => $voicecommands,
        'talk_and_type'         => $talk_and_type,
        'color_blind'           => $color_blind,
        'blind_profile' => $blind_profile,
        'elderly_profile' => $elderly_profile,
        'motor_impaired_profile' => $motor_impaired_profile,
        'visually_impaired_profile' => $visually_impaired_profile,
        'color_blind_profile' => $color_blind_profile,
        'dyslexia_profile' => $dyslexia_profile,
        'cognitive_and_learning_profile' => $cognitive_and_learning_profile,
        'seizure_safe_profile' => $seizure_safe_profile,
        'ADHD_profile' => $ADHD_profile,
        'image_hide' => $image_hide,
        'video_hide' => $video_hide,
        'stop_animation' => $stop_animation,
        'text_speech' => $text_speech,
        'accessibility_assistant' => $accessibility_assistant,
        'reset_all' => $reset_all,
        'statement' => $statement,
        'hide_interface' => $hide_interface,
        'cancel' => $cancel,
        'default' => $default,
        'cursor' => $cursor,
        'filter_content' => $filter_content,
        'virtual_keyboard' => $virtual_keyboard,
        'contrast' => $contrast

      );
    } else {
      echo '<div class="alert alert-danger alert-dismissible">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> <strong>' . esc_html__('Error!', 'accessibility-assistant') . ' </strong>';
      foreach ($error as $err) {
        echo ' ' . esc_html($err) . ', ';
      }
      echo '</div>';
    }

    $returnsenddata = $this->api->call('/languageUpdate', $send_data, 'post');
    // echo 'here';
    // echo '<pre>';
    // print_r($returnsenddata);
    // echo '</pre>';
    // exit;
    if ($returnsenddata['status'] == 200) {
      echo '<div class="alert alert-success alert-dismissible">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> <strong>' . esc_html__('Success!', 'accessibility-assistant') . ' </strong> </div>';
      $content = $this->api->call('/NewGetShopData', $data, 'get');
      $content = is_array($content) ? $content : [];
      $content['data'] = is_array($content['data'] ?? null) ? $content['data'] : [];
      $content['data']['language_translations_data'] = is_array($content['data']['language_translations_data'] ?? null) ? $content['data']['language_translations_data'] : [];
      $content['data'] = wp_parse_args($content['data'], [
        'plan' => $current_plan,
        'language_translations_data' => [],
      ]);
      $content['data']['language_translations_data'] = wp_parse_args($content['data']['language_translations_data'], $language_translation_defaults);
      $current_plan = $content['data']['plan'];
    } elseif ($returnsenddata['status'] == 400) {
      echo '<div class="alert alert-danger alert-dismissible">
      <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> <strong>' . esc_html__('Error!', 'accessibility-assistant') . ' </strong>';
      echo esc_html($returnsenddata['messages']);
      echo '</div>';
    } else {
      echo '<div class="alert alert-danger alert-dismissible">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a> <strong>' . esc_html__('Error!', 'accessibility-assistant') . ' </strong>';
      echo esc_html($returnsenddata['messages']);
      echo '</div>';
    }
  }
}

?>
<?php
if (isset($_POST['plugin_language'])) {
  $selected_lang = sanitize_text_field($_POST['plugin_language']);
  update_option('my_plugin_selected_language', $selected_lang);

  // Optional: Reload immediately to apply the language
  wp_redirect($_SERVER['REQUEST_URI']);
  exit;
}

?>
<!-- header -->
<div class="cc-aa-user-admin cc-aa-user-admin-language-controller-settings">
  <div class="loader" style="display: none;">
  </div>

  <div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between">
    <div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">

      <div class="cc-aa-user-admin-language-controller-title-wrap">
        <h2 class="cc-aa-user-admin-page-title"><?php _e('Language Controllers', 'accessibility-assistant'); ?></h2>
      </div>
    </div>
    <div class="cc-aa-user-admin-header-right">
      <button id="btnBack" class="cc-aa-user-admin-squer-button"><?php _e('Back', 'accessibility-assistant'); ?></button>
      <form method="post" id="language-switcher-form" class="language-switcher-form cc-aa-user-admin-language-controller-hidden-language-switch">
        <label for="plugin_language">Select Language:</label>
        <select name="plugin_language" id="plugin_language" class="plugin_language">
          <?php
          $current_lang = get_option('my_plugin_selected_language', 'en_US');
                  $languages = [
                        'af_ZA' => 'Afrikaans',
                        'sq_AL' => 'Albanian',
                        'ar_SA' => 'Arabic',
                        'ar_JO' => 'Arabic (Jordan)',
                        'hy_AM' => 'Armenian',
                        'hyw_AM' => 'Armenian (Western)',
                        'az_AZ' => 'Azerbaijani',
                        'eu_ES' => 'Basque',
                        'be_BY' => 'Belarusian',
                        'bs_BA' => 'Bosnian',
                        'bg_BG' => 'Bulgarian',
                        'my_MM' => 'Burmese',
                        'ca_ES' => 'Catalan',
                        'ceb_PH' => 'Cebuano',
                        'zh_TW' => 'Chinese (Traditional)',
                        'zh_CN' => 'Chinese',
                        'hak_TW' => 'Chinese (Hakka)',
                        'hr_HR' => 'Croatian',
                        'cs_CZ' => 'Czech',
                        'da_DK' => 'Danish',
                        'dv_MV' => 'Dhivehi',
                        'nl_BE' => 'Dutch (Flemish)',
                        'nl_NL' => 'Dutch',
                        'en_US' => 'English',
                        'en_GB' => 'English (UK)',
                        'et_EE' => 'Estonian',
                        'fi_FI' => 'Finnish',
                        'fil_PH' => 'Filipino',
                        'fr_CA' => 'French (Canada)',
                        'fr_FR' => 'French',
                        'ff_SN' => 'Fulah',
                        'ka_GE' => 'Georgian',
                        'de_DE' => 'German',
                        'el_GR' => 'Greek',
                        'ht_HT' => 'Haitian Creole',
                        'ha_NG' => 'Hausa',
                        'haw_US' => 'Hawaiian',
                        'he_IL' => 'Hebrew',
                        'hil_PH' => 'Hiligaynon',
                        'hu_HU' => 'Hungarian',
                        'is_IS' => 'Icelandic',
                        'ig_NG' => 'Igbo',
                        'id_ID' => 'Indonesian',
                        'ga_IE' => 'Irish',
                        'it_IT' => 'Italian',
                        'ja_JP' => 'Japanese',
                        'jv_ID' => 'Javanese',
                        'kea_CV' => 'Kabuverdianu',
                        'km_KH' => 'Khmer',
                        'rn_BI' => 'Kirundi',
                        'ko_KR' => 'Korean',
                        'ksw_MM' => 'Karen (Sâ€™gaw)',
                        'ku_TR' => 'Kurdish',
                        'ky_KG' => 'Kyrgyz',
                        'lo_LA' => 'Lao',
                        'la_VA' => 'Latin',
                        'lv_LV' => 'Latvian',
                        'lt_LT' => 'Lithuanian',
                        'lb_LU' => 'Luxembourgish',
                        'mk_MK' => 'Macedonian',
                        'ms_MY' => 'Malay',
                        'mt_MT' => 'Maltese',
                        'mi_NZ' => 'Maori',
                        'mn_MN' => 'Mongolian',
                        'no_NO' => 'Norwegian',
                        'pl_PL' => 'Polish',
                        'pt_BR' => 'Portuguese (Brazil)',
                        'pt_PT' => 'Portuguese',
                        'qu_PE' => 'Quechua',
                        'rom_MD' => 'Romani',
                        'ro_RO' => 'Romanian',
                        'ru_RU' => 'Russian',
                        'smj_NO' => 'Sami (Lule)',
                        'sm_WS' => 'Samoan',
                        'sr_ME' => 'Serbian (Montenegro)',
                        'sr_RS' => 'Serbian',
                        'sk_SK' => 'Slovak',
                        'sl_SI' => 'Slovenian',
                        'es_ES' => 'Spanish',
                        'sw_TZ' => 'Swahili',
                        'sv_SE' => 'Swedish',
                        'tt_RU' => 'Tatar',
                        'th_TH' => 'Thai',
                        'to_TO' => 'Tongan',
                        'tr_TR' => 'Turkish',
                        'uk_UA' => 'Ukrainian',
                        'uz_UZ' => 'Uzbek',
                        'vi_VN' => 'Vietnamese',
                        'cy_GB' => 'Welsh',
                        'wo_SN' => 'Wolof',
                        'xh_ZA' => 'Xhosa',
                        'yi_001' => 'Yiddish',
                        'yo_NG' => 'Yoruba',
                    ];


          foreach ($languages as $code => $label) {
            $selected = ($current_lang === $code) ? 'selected' : '';
            echo "<option value='$code' $selected>$label</option>";
          }
          ?>
        </select>
      </form>
    </div>
  </div>

  <form method="post" id="accessibility_language_frm" class="accessibility_language_frm">
    <?php wp_nonce_field('accessibility_lang_nonce', 'accessibility_lang_nonce'); ?>
    <input id="shopid" type="hidden" name="shopid" class="form-control" value="<?php echo esc_attr($shopid); ?>">
    <!-- edit-langauges-inner-whitediv -->
    <div class="cc-aa-user-admin-content">
      <div class="cc-aa-user-admin-language-controller-inner">
        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title screen-reader-text"><?php _e('Language Controllers', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-language-controller-switches d-flex flex-item-center flex-wrap gap-10">
            <label for="default_language_switcher" class="cc-aa-user-admin-switch-button <?php echo ($current_plan == '') ? 'no-access-allowed' : ''; ?>">
              <input type="checkbox" class="cc-aa-user-admin-switch-input" id="default_language_switcher" name="default_language_switcher" <?php if ($content['data']['language_translations_data']['is_default'] == 1) {
                                                                                                        echo "checked";
                                                                                                      }
                                                                                                      if ($current_plan == '') {
                                                                                                        echo ' disabled';
                                                                                                      } ?>>
              <span class="cc-aa-user-admin-switch-navigator"></span>
              <span class="cc-aa-user-admin-switch-button-label font-semibold large-text">
                <?php
                /* translators: %s is the name of the language (e.g. English) */
                printf(
                  __('Set %s Default Language', 'accessibility-assistant'),
                  esc_html($content['data']['language_translations_data']['language_name'])
                );
                ?>
              </span>
            </label>
            <label for="visible_lang_switcher" class="cc-aa-user-admin-switch-button <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
              <input type="checkbox" class="cc-aa-user-admin-switch-input" name="visible_lang_switcher" id="visible_lang_switcher" <?php if ($content['data']['language_translations_data']['is_visible'] == 1) {
                                                                                                echo "checked";
                                                                                              }
                                                                                              if ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') {
                                                                                                echo " disabled";
                                                                                              } ?>>
              <span class="cc-aa-user-admin-switch-navigator"></span>
              <span class="cc-aa-user-admin-switch-button-label font-semibold large-text"><?php _e('Show Language', 'accessibility-assistant'); ?></span>
            </label>
          </div>
        </div>
        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title"><?php _e('Navigation and Interaction Controllers', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-form-fields d-grid grid-column-3 <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Keyboard Nav', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Keyboard Nav', 'accessibility-assistant'); ?>" id="keyboard_nav" name="keyboard_nav" value="<?php echo esc_attr(__($content['data']['language_translations_data']['keyboard_nav'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Cursor', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Cursor', 'accessibility-assistant'); ?>" id="cursor" name="cursor" value="<?php echo esc_attr(__($content['data']['language_translations_data']['cursor'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Big Cursor', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Big Cursor', 'accessibility-assistant'); ?>" id="big_cursor" name="big_cursor" value="<?php echo esc_attr(__($content['data']['language_translations_data']['big_cursor'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Reading Guide', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Reading Guide', 'accessibility-assistant'); ?>" id="reading_guide" name="reading_guide" value="<?php echo esc_attr(__($content['data']['language_translations_data']['reading_guide'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Search', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Search', 'accessibility-assistant'); ?>" id="search" name="search" value="<?php echo esc_attr(__($content['data']['language_translations_data']['search'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
          </div>
        </div>
        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title"><?php _e('Visual Customization Controllers', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-form-fields d-grid grid-column-3 <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('High Saturation', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('High Saturation', 'accessibility-assistant'); ?>" id="high_saturation" name="high_saturation" value="<?php echo esc_attr(__($content['data']['language_translations_data']['high_saturation'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Low Saturation', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Low Saturation', 'accessibility-assistant'); ?>" id="low_saturation" name="low_saturation" value="<?php echo esc_attr(__($content['data']['language_translations_data']['low_saturation'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Desaturate', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Desaturate', 'accessibility-assistant'); ?>" id="desaturate" name="desaturate" value="<?php echo esc_attr(__($content['data']['language_translations_data']['desaturate'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Invert Colors', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Invert Colors', 'accessibility-assistant'); ?>" id="invert_colors" name="invert_colors" value="<?php echo esc_attr(__($content['data']['language_translations_data']['invert_colors'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Contrast', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Contrast', 'accessibility-assistant'); ?>" id="dark_contrast" name="contrast" value="<?php echo esc_attr(__($content['data']['language_translations_data']['contrast'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Dark Contrast', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Dark Contrast', 'accessibility-assistant'); ?>" id="dark_contrast" name="dark_contrast" value="<?php echo esc_attr(__($content['data']['language_translations_data']['dark_contrast'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Light Contrast', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Light Contrast', 'accessibility-assistant'); ?>" id="light_contrast" name="light_contrast" value="<?php echo esc_attr(__($content['data']['language_translations_data']['light_contrast'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php _e('Bigger Text', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php _e('Bigger Text', 'accessibility-assistant'); ?>" id="bigger_text" name="bigger_text" value="<?php echo esc_attr(__($content['data']['language_translations_data']['bigger_text'], 'accessibility-assistant')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

          </div>
        </div>

        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title"><?php esc_html_e('Text Customization Controllers', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-form-fields d-grid grid-column-3 <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Highlight Links', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" id="highlight_links" name="highlight_links" placeholder="<?php esc_attr_e('Highlight Links', 'accessibility-assistant'); ?>" value="<?php echo esc_attr($content['data']['language_translations_data']['highlight_links']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Word Spacing', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Word Spacing', 'accessibility-assistant'); ?>" id="word_spacing" name="word_spacing" value="<?php echo esc_attr($content['data']['language_translations_data']['word_spacing']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Letter Spacing', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Letter Spacing', 'accessibility-assistant'); ?>" id="letter_spacing" name="letter_spacing" value="<?php echo esc_attr($content['data']['language_translations_data']['letter_spacing']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Line Height', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Line Height', 'accessibility-assistant'); ?>" id="line_height" name="line_height" value="<?php echo esc_attr($content['data']['language_translations_data']['line_height']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Alignment', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Alignment', 'accessibility-assistant'); ?>" id="alignment" name="alignment" value="<?php echo esc_attr($content['data']['language_translations_data']['alignment']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Left Alignment', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Left Alignment', 'accessibility-assistant'); ?>" id="left_alignment" name="left_alignment" value="<?php echo esc_attr($content['data']['language_translations_data']['left_alignment']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Right Alignment', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Right Alignment', 'accessibility-assistant'); ?>" id="right_alignment" name="right_alignment" value="<?php echo esc_attr($content['data']['language_translations_data']['right_alignment']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Center', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Center', 'accessibility-assistant'); ?>" id="center" name="center" value="<?php echo esc_attr($content['data']['language_translations_data']['center']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Readable Fonts', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Readable Fonts', 'accessibility-assistant'); ?>" id="readable_fonts" name="readable_fonts" value="<?php echo esc_attr($content['data']['language_translations_data']['readable_fonts']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Reading Mask', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Reading Mask', 'accessibility-assistant'); ?>" id="reading_mask" name="reading_mask" value="<?php echo esc_attr($content['data']['language_translations_data']['reading_mask']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Highlight Titles', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Highlight Titles', 'accessibility-assistant'); ?>" id="highlight_titles" name="highlight_titles" value="<?php echo esc_attr($content['data']['language_translations_data']['highlight_titles']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Text Enhancer', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Text Enhancer', 'accessibility-assistant'); ?>" id="text_magnifier" name="text_magnifier" value="<?php echo esc_attr($content['data']['language_translations_data']['text_magnifier']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Image Alt Tooltip', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Image Alt Tooltip', 'accessibility-assistant'); ?>" id="image_alt_tooltip" name="image_alt_tooltip" value="<?php echo esc_attr($content['data']['language_translations_data']['image_alt_tooltip']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Adjust Text Colors', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Text Colors', 'accessibility-assistant'); ?>" id="text_colors" name="text_colors" value="<?php echo esc_attr($content['data']['language_translations_data']['text_colors']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Adjust Title Colors', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Title Colors', 'accessibility-assistant'); ?>" id="title_colors" name="title_colors" value="<?php echo esc_attr($content['data']['language_translations_data']['title_colors']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Adjust Background Colors', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Background Colors', 'accessibility-assistant'); ?>" id="background_colors" name="background_colors" value="<?php echo esc_attr($content['data']['language_translations_data']['background_colors']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <!-- <div class="cc-aa-user-admin-form-field">
              <label><?php //esc_html_e('Smart Contrast', 'accessibility-assistant'); 
                      ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php //esc_attr_e('Smart Contrast', 'accessibility-assistant'); 
                                              ?>" id="smart_contrast" name="smart_contrast" value="<?php //echo esc_attr($content['data']['language_translations_data']['smart_contrast']); 
                                                                                                    ?>">
            </div> -->

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Mute Sounds', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Mute Sounds', 'accessibility-assistant'); ?>" id="mute_sounds" name="mute_sounds" value="<?php echo esc_attr($content['data']['language_translations_data']['mute_sounds']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Content Scaling', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Content Scaling', 'accessibility-assistant'); ?>" id="content_scaling" name="content_scaling" value="<?php echo esc_attr($content['data']['language_translations_data']['content_scaling']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('GIF Hide', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('GIF Hide', 'accessibility-assistant'); ?>" id="gif_hide" name="gif_hide" value="<?php echo esc_attr($content['data']['language_translations_data']['gif_hide']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Read Mode', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Read Mode', 'accessibility-assistant'); ?>" id="read_mode" name="read_mode" value="<?php echo esc_attr($content['data']['language_translations_data']['read_mode']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Useful Links', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Useful Links', 'accessibility-assistant'); ?>" id="useful_links" name="useful_links" value="<?php echo esc_attr($content['data']['language_translations_data']['useful_links']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Highlight Hover', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Highlight Hover', 'accessibility-assistant'); ?>" id="highlight_hover" name="highlight_hover" value="<?php echo esc_attr($content['data']['language_translations_data']['highlight_hover']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Highlight Focus', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Highlight Focus', 'accessibility-assistant'); ?>" id="highlight_focus" name="highlight_focus" value="<?php echo esc_attr($content['data']['language_translations_data']['highlight_focus']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Big Black Cursor', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Bigblack Cursor', 'accessibility-assistant'); ?>" id="bigblack_cursor" name="bigblack_cursor" value="<?php echo esc_attr($content['data']['language_translations_data']['bigblack_cursor']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Profile Settings', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Profile Settings', 'accessibility-assistant'); ?>" id="profile_settings" name="profile_settings" value="<?php echo esc_attr($content['data']['language_translations_data']['profile_settings']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Blind', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Blind', 'accessibility-assistant'); ?>" id="blind_profile" name="blind_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['blind_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Elderly', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Elderly', 'accessibility-assistant'); ?>" id="elderly_profile" name="elderly_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['elderly_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Motor Impaired', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Motor Impaired', 'accessibility-assistant'); ?>" id="motor_impaired_profile" name="motor_impaired_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['motor_impaired_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Visually Impaired', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Visually Impaired', 'accessibility-assistant'); ?>" id="visually_impaired_profile" name="visually_impaired_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['visually_impaired_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Color Blind', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Color Blind', 'accessibility-assistant'); ?>" id="color_blind_profile" name="color_blind_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['color_blind_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Dyslexia', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Dyslexia', 'accessibility-assistant'); ?>" id="dyslexia_profile" name="dyslexia_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['dyslexia_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Cognitive and Learning', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Cognitive and Learning', 'accessibility-assistant'); ?>" id="cognitive_and_learning_profile" name="cognitive_and_learning_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['cognitive_and_learning_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Seizure Safe', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Seizure Safe', 'accessibility-assistant'); ?>" id="seizure_safe_profile" name="seizure_safe_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['seizure_safe_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('ADHD', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('ADHD', 'accessibility-assistant'); ?>" id="ADHD_profile" name="ADHD_profile" value="<?php echo esc_attr($content['data']['language_translations_data']['ADHD_profile']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Voice Navigation', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Voice Navigation', 'accessibility-assistant'); ?>" id="voicecommands" name="voicecommands" value="<?php echo esc_attr($content['data']['language_translations_data']['voicecommands']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Talk & Type', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Talk And Type', 'accessibility-assistant'); ?>" id="talk_and_type" name="talk_and_type" value="<?php echo esc_attr($content['data']['language_translations_data']['talk_and_type']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Color Blind Options', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Color Blind', 'accessibility-assistant'); ?>" id="color_blind" name="color_blind" value="<?php echo esc_attr($content['data']['language_translations_data']['color_blind']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Virtual Keyboard', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Virtual Keyboard', 'accessibility-assistant'); ?>" id="virtual_keyboard" name="virtual_keyboard" value="<?php echo esc_attr($content['data']['language_translations_data']['virtual_keyboard']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>

            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Filter Content', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Filter Content', 'accessibility-assistant'); ?>" id="filter_content" name="filter_content" value="<?php echo esc_attr($content['data']['language_translations_data']['filter_content']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
          </div>
        </div>

        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title"><?php esc_html_e('Media Control', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-form-fields d-grid grid-column-3 <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Image Hide', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Image Hide', 'accessibility-assistant'); ?>" id="image_hide" name="image_hide" value="<?php echo esc_attr($content['data']['language_translations_data']['image_hide']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Video Hide', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Video Hide', 'accessibility-assistant'); ?>" id="video_hide" name="video_hide" value="<?php echo esc_attr($content['data']['language_translations_data']['video_hide']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Stop Animation', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Stop Animation', 'accessibility-assistant'); ?>" id="stop_animation" name="stop_animation" value="<?php echo esc_attr($content['data']['language_translations_data']['stop_animation']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
          </div>
        </div>

        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title"><?php esc_html_e('Speech Support', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-form-fields d-grid grid-column-3 <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Text Speech', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Text Speech', 'accessibility-assistant'); ?>" id="text_speech" name="text_speech" value="<?php echo esc_attr($content['data']['language_translations_data']['text_speech']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
          </div>
        </div>

        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-lang-controller-card">
          <div class="cc-aa-user-admin-card-header">
            <h3 class="cc-aa-user-admin-card-title"><?php esc_html_e('Utility Settings', 'accessibility-assistant'); ?></h3>
          </div>
          <div class="cc-aa-user-admin-form-fields d-grid grid-column-3 <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Accessibility Assistant', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Accessibility Assistant', 'accessibility-assistant'); ?>" id="accessibility_assistant" name="accessibility_assistant" value="<?php echo esc_attr($content['data']['language_translations_data']['accessibility_assistant']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Reset all', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Reset all', 'accessibility-assistant'); ?>" id="reset_all" name="reset_all" value="<?php echo esc_attr($content['data']['language_translations_data']['reset_all']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Statement', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Statement', 'accessibility-assistant'); ?>" id="statement" name="statement" value="<?php echo esc_attr($content['data']['language_translations_data']['statement']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Hide Interface', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Hide Interface', 'accessibility-assistant'); ?>" id="hide_interface" name="hide_interface" value="<?php echo esc_attr($content['data']['language_translations_data']['hide_interface']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Cancel', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Cancel', 'accessibility-assistant'); ?>" id="cancel" name="cancel" value="<?php echo esc_attr($content['data']['language_translations_data']['cancel']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
            <div class="cc-aa-user-admin-form-field">
              <label><?php esc_html_e('Default', 'accessibility-assistant'); ?></label>
              <input type="text" class="cc-aa-user-admin-form-input" placeholder="<?php esc_attr_e('Default', 'accessibility-assistant'); ?>" id="default" name="default" value="<?php echo esc_attr($content['data']['language_translations_data']['default']); ?>" <?php echo ($current_plan == 'basic' || $current_plan == 'pro' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>>
            </div>
          </div>
        </div>


        <div class="cc-aa-user-admin-bottom-button">
          <button class="cc-aa-user-admin-button cc-aa-user-admin-large-button cc-aa-user-admin-primary-color-button <?php echo ($current_plan == '') ? 'no-access-allowed' : ''; ?>" name="btnAdd" type="submit" <?php echo ($current_plan == '') ? 'disabled' : ''; ?>><?php _e('Save', 'accessibility-assistant'); ?></button>
        </div>
      </div>
    </div>
  </form>
  <div class="cc-aa-user-admin-footer font-medium large-text">
    <p class="cc-aa-user-admin-footer-text">
      <?php
      /* translators: %s: HTML link to the Contact Us page */
      printf(
        esc_html__('Have questions or need assistance? %s', 'accessibility-assistant'),
        '<a href="' . esc_url('https://accessibilityassistant.com/report-a-problem/') . '" target="_blank">' . esc_html__('Contact us', 'accessibility-assistant') . '</a>'
      );
      ?>
    </p>
  </div>
</div>

