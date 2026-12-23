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

// Employee Directory Shortcode
function em_employee_directory_shortcode()
{

    $employees = get_posts([
        'post_type'      => 'employee',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ]);

    if (empty($employees)) {
        return '<p>No employees found.</p>';
    }

    ob_start();
?>

    <div class="employee-directory">

        <h2>Employee Directory</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joining Date</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($employees as $employee) :

                    $id = $employee->ID;
                    $departments = get_the_terms($id, 'employee_department');

                    $department_names = [];

                    if ($departments && !is_wp_error($departments)) {
                        $department_names = wp_list_pluck($departments, 'name');
                    }
                ?>

                    <tr>
                        <td><?php echo esc_html($employee->post_title); ?></td>

                        <td><?php echo esc_html(implode(', ', $department_names)); ?></td>

                        <td><?php echo esc_html(get_post_meta($id, '_employee_designation', true)); ?></td>

                        <td><?php echo esc_html(get_post_meta($id, '_employee_email', true)); ?></td>

                        <td><?php echo esc_html(get_post_meta($id, '_employee_phone', true)); ?></td>

                        <td><?php echo esc_html(get_post_meta($id, '_employee_joining_date', true)); ?></td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

<?php

    return ob_get_clean();
}

add_shortcode('employee_directory', 'em_employee_directory_shortcode');

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'em-employee-directory',
        EM_PLUGIN_URL . 'assets/css/employee-directory.css',
        [],
        '1.0'
    );
});
