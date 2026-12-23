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

    wp_enqueue_script(
        'em-directory',
        EM_PLUGIN_URL . 'assets/js/employee-directory.js',
        [],
        '1.0',
        true
    );

    wp_localize_script('em-directory', 'emAjax', [
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('em_directory_nonce'),
    ]);

    $departments = get_terms([
        'taxonomy'   => 'employee_department',
        'hide_empty' => false,
    ]);

    ob_start();
?>

    <div class="employee-directory">

        <h2>Employee Directory</h2>

        <div class="employee-filters">

            <input type="text" id="employee-search"
                placeholder="Search employee by name">

            <select id="department-filter">
                <option value="">All Departments</option>

                <?php if (!is_wp_error($departments)) :
                    foreach ($departments as $department) : ?>

                        <option value="<?php echo esc_attr($department->term_id); ?>">
                            <?php echo esc_html($department->name); ?>
                        </option>

                <?php endforeach;
                endif; ?>

            </select>

        </div>

        <div id="employee-results">
            <?php echo em_get_employee_results(); ?>
        </div>

    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('employee_directory', 'em_employee_directory_shortcode');

function em_get_employee_results($search = '', $department = '')
{

    $args = [
        'post_type'      => 'employee',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        's'              => $search,
    ];

    if ($department) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'employee_department',
                'field'    => 'term_id',
                'terms'    => absint($department),
            ],
        ];
    }

    $employees = new WP_Query($args);

    ob_start();

    if ($employees->have_posts()) : ?>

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
                <?php while ($employees->have_posts()) :
                    $employees->the_post();

                    $id = get_the_ID();
                    $terms = get_the_terms($id, 'employee_department');
                    $names = ($terms && !is_wp_error($terms))
                        ? wp_list_pluck($terms, 'name')
                        : [];
                ?>

                    <tr>
                        <td><?php echo esc_html(get_the_title()); ?></td>
                        <td><?php echo esc_html(implode(', ', $names)); ?></td>
                        <td><?php echo esc_html(get_post_meta($id, '_employee_designation', true)); ?></td>
                        <td><?php echo esc_html(get_post_meta($id, '_employee_email', true)); ?></td>
                        <td><?php echo esc_html(get_post_meta($id, '_employee_phone', true)); ?></td>
                        <td><?php echo esc_html(get_post_meta($id, '_employee_joining_date', true)); ?></td>
                    </tr>

                <?php endwhile; ?>
            </tbody>
        </table>

    <?php else : ?>

        <p>No employees found.</p>

<?php endif;

    wp_reset_postdata();

    return ob_get_clean();
}

function em_filter_employees()
{

    check_ajax_referer('em_directory_nonce', 'nonce');

    $search = sanitize_text_field(wp_unslash($_POST['search'] ?? ''));
    $department = absint($_POST['department'] ?? 0);

    echo em_get_employee_results($search, $department);

    wp_die();
}

add_action('wp_ajax_em_filter_employees', 'em_filter_employees');
add_action('wp_ajax_nopriv_em_filter_employees', 'em_filter_employees');

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'em-employee-directory',
        EM_PLUGIN_URL . 'assets/css/employee-directory.css',
        [],
        '1.0'
    );
});
