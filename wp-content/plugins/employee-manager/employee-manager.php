<?php

/**
 * Plugin Name: Employee Manager
 * Plugin URI: 
 * Description: A custom plugin to manage employee records.
 * Version: 1.0.0
 * Author: Riya
 * Text Domain: employee-manager
 */

if (!defined('ABSPATH')) {
    exit;
}

define('EM_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('EM_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once EM_PLUGIN_PATH . 'includes/class-employee-post-type.php';
require_once EM_PLUGIN_PATH . 'includes/class-employee-fields.php';
require_once EM_PLUGIN_PATH . 'includes/class-employee-validation.php';


function em_initialize_plugin()
{
    new Employee_Post_Type();
    new Employee_Fields();
    new Employee_Validation();
}

add_action('plugins_loaded', 'em_initialize_plugin');
