<?php

namespace memberpress\courses\lib;

if (!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
}

use memberpress\courses as base;

class Validate
{
    public static function not_null($var, $field = '')
    {
        if (is_null($var)) {
            // Translators: %s: field name.
            throw new ValidationException(sprintf(esc_html__('%s must not be empty', 'memberpress-courses'), esc_html($field)));
        }
    }

    public static function not_empty($var, $field = '')
    {
        if ($var === '' || $var === '0' || $var === 0 || $var === false) {
            // Translators: %s: field name.
            throw new ValidationException(sprintf(esc_html__('%s must not be empty', 'memberpress-courses'), esc_html($field)));
        }
    }

    public static function not_empty_string($var, $field = '')
    {
        if (!is_string($var) || $var === '') {
            // Translators: %s: field name.
            throw new ValidationException(sprintf(esc_html__('%s must not be empty', 'memberpress-courses'), esc_html($field)));
        }
    }

    public static function is_bool($var, $field = '')
    {
        if (!is_bool($var) && $var != 0 && $var != 1) {
            // Translators: %s: field name.
            throw new ValidationException(sprintf(esc_html__('%s must be true or false', 'memberpress-courses'), esc_html($field)));
        }
    }

    public static function is_array($var, $field = '')
    {
        if (!is_array($var)) {
            // Translators: %s: field name.
            throw new ValidationException(sprintf(esc_html__('%s must be an array', 'memberpress-courses'), esc_html($field)));
        }
    }

    public static function is_in_array($var, $lookup, $field = '')
    {
        if (is_array($lookup) && !in_array($var, $lookup)) {
            throw new ValidationException(
                sprintf(
                    // Translators: 1: field name, 2: valid values, 3: invalid value.
                    esc_html__('%1$s must be %2$s NOT %3$s', 'memberpress-courses'),
                    esc_html($field),
                    esc_html(implode(' ' . esc_html__('or', 'memberpress-courses') . ' ', $lookup)),
                    esc_html($var)
                )
            );
        }
    }

    public static function is_url($var, $field = '')
    {
        if (!Utils::is_url($var)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid url', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function is_currency($var, $min = 0.00, $max = null, $field = '')
    {
        if (!is_numeric($var) || $var < $min || (!is_null($max) && $var > $max)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid representation of currency', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function is_numeric($var, $min = 0, $max = null, $field = '')
    {
        if (!is_numeric($var) || $var < $min || (!is_null($max) && $var > $max)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid number', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function is_email($var, $field = '')
    {
        if (!Utils::is_email($var)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid email', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function is_phone($var, $field = '')
    {
        if (!Utils::is_phone($var)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid phone number', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function is_ip_addr($var, $field = '')
    {
        if (!Utils::is_ip($var)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid IP Address', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function is_date($var, $field = '')
    {
        if (!Utils::is_date($var)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid date', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    // Pretty much all we can do here is make sure it's a number and not empty
    public static function is_timestamp($var, $field = '')
    {
        if (empty($var) || !is_numeric($var)) {
            // Translators: 1: field name, 2: invalid value.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must be a valid timestamp', 'memberpress-courses'), esc_html($field), esc_html($var)));
        }
    }

    public static function regex($pattern, $var, $field = '')
    {
        if (!preg_match($pattern, $var)) {
            // Translators: 1: field name, 2: invalid value, 3: regex pattern.
            throw new ValidationException(sprintf(esc_html__('%1$s (%2$s) must match the regex pattern: %3$s', 'memberpress-courses'), esc_html($field), esc_html($var), esc_html($pattern)));
        }
    }
}
