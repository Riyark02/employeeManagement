
<?php

if (!defined('ABSPATH')) {
    exit;
}

class Employee_Post_Type {

    public function __construct() {
        add_action('init', [$this, 'register_employee_post_type']);
    }

    public function register_employee_post_type() {

        $labels = [
            'name'               => 'Employees',
            'singular_name'      => 'Employee',
            'menu_name'          => 'Employees',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Employee',
            'edit_item'          => 'Edit Employee',
            'new_item'           => 'New Employee',
            'view_item'          => 'View Employee',
            'search_items'       => 'Search Employees',
            'not_found'          => 'No employees found',
            'not_found_in_trash' => 'No employees found in Trash',
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'menu_icon'          => 'dashicons-groups',
            'supports'           => ['title'],
            'has_archive'        => true,
            'rewrite'            => ['slug' => 'employees'],
            'show_in_rest'       => true,
        ];

        register_post_type('employee', $args);
    }
}
