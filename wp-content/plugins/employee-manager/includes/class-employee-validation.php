<?php

if (!defined('ABSPATH')) {
    exit;
}

class Employee_Validation
{

    public function __construct()
    {
        add_action('admin_notices', [$this, 'display_validation_message']);
    }

    public static function validate_employee_fields($data)
    {

        $errors = [];

        // Employee Name
        if (empty(trim($data['employee_name']))) {
            $errors[] = 'Employee name is required.';
        }

        // Email
        if (empty($data['employee_email'])) {
            $errors[] = 'Email address is required.';
        } elseif (!is_email($data['employee_email'])) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Phone (Optional)
        if (!empty($data['employee_phone'])) {

            if (!preg_match('/^[0-9]{10}$/', $data['employee_phone'])) {
                $errors[] = 'Phone number must contain exactly 10 digits.';
            }
        }

        // Designation
        if (empty(trim($data['employee_designation']))) {
            $errors[] = 'Designation is required.';
        }

        // Joining Date
        if (empty($data['employee_joining_date'])) {
            $errors[] = 'Joining date is required.';
        } else {

            $date = DateTime::createFromFormat('Y-m-d', $data['employee_joining_date']);

            if (!$date || $date->format('Y-m-d') !== $data['employee_joining_date']) {
                $errors[] = 'Please enter a valid joining date.';
            }
        }

        // Department
        if (empty($data['employee_department'])) {
            $errors[] = 'Please select a department.';
        }

        return $errors;
    }

    public function display_validation_message()
    {

        $key = 'employee_validation_errors_' . get_current_user_id();
        $errors = get_transient($key);

        if (!empty($errors)) {

            delete_transient($key);

            echo '<div class="notice notice-error is-dismissible"><ul>';

            foreach ($errors as $error) {
                echo '<li>' . esc_html($error) . '</li>';
            }

            echo '</ul></div>';
        }
    }
}
