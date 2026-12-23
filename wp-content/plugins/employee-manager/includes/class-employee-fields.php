<?php

if (!defined('ABSPATH')) {
    exit;
}

class Employee_Fields
{

    public function __construct()
    {
        add_action('init', [$this, 'register_department_taxonomy']);
        add_action('add_meta_boxes', [$this, 'add_employee_meta_box']);
        add_action('save_post_employee', [$this, 'save_employee_fields']);

        add_filter('manage_employee_posts_columns', [$this, 'add_employee_columns']);
        add_action('manage_employee_posts_custom_column', [$this, 'display_employee_columns'], 10, 2);
    }

    public function register_department_taxonomy()
    {

        $labels = [
            'name'          => 'Departments',
            'singular_name' => 'Department',
            'menu_name'     => 'Departments',
            'add_new_item'  => 'Add New Department',
        ];

        $args = [
            'labels'            => $labels,
            'public'            => true,
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
        ];

        register_taxonomy('employee_department', ['employee'], $args);
    }

    public function add_employee_meta_box()
    {

        add_meta_box(
            'employee_details',
            'Employee Details',
            [$this, 'render_employee_fields'],
            'employee',
            'normal',
            'high'
        );
    }

    public function render_employee_fields($post)
    {

        wp_nonce_field('save_employee_details', 'employee_details_nonce');

        $email = get_post_meta($post->ID, '_employee_email', true);
        $phone = get_post_meta($post->ID, '_employee_phone', true);
        $designation = get_post_meta($post->ID, '_employee_designation', true);
        $joining_date = get_post_meta($post->ID, '_employee_joining_date', true);
?>

        <p>
            <label for="employee_email">Email Address</label><br>
            <input type="email" id="employee_email" name="employee_email" required
                value="<?php echo esc_attr($email); ?>" class="widefat">
        </p>

        <p>
            <label for="employee_phone">Phone Number</label><br>
            <input type="tel" id="employee_phone" name="employee_phone"
                value="<?php echo esc_attr($phone); ?>" class="widefat">
        </p>

        <p>
            <label for="employee_designation">Designation</label><br>
            <input type="text" id="employee_designation" name="employee_designation" required
                value="<?php echo esc_attr($designation); ?>" class="widefat">
        </p>

        <p>
            <label for="employee_joining_date">Joining Date</label><br>
            <input type="date" id="employee_joining_date" name="employee_joining_date" required
                value="<?php echo esc_attr($joining_date); ?>" class="widefat">
        </p>

<?php
    }

    public function save_employee_fields($post_id)
    {

        if (
            !isset($_POST['employee_details_nonce']) ||
            !wp_verify_nonce(
                sanitize_text_field(wp_unslash($_POST['employee_details_nonce'])),
                'save_employee_details'
            )
        ) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $post = get_post($post_id);

        $department = $_POST['tax_input']['employee_department'] ?? [];

        if (empty($department)) {
            $department = wp_get_object_terms(
                $post_id,
                'employee_department',
                ['fields' => 'ids']
            );
        }

        $data = [
            'employee_name' => $post->post_title,
            'employee_email' => sanitize_email(wp_unslash($_POST['employee_email'] ?? '')),
            'employee_phone' => sanitize_text_field(wp_unslash($_POST['employee_phone'] ?? '')),
            'employee_designation' => sanitize_text_field(wp_unslash($_POST['employee_designation'] ?? '')),
            'employee_joining_date' => sanitize_text_field(wp_unslash($_POST['employee_joining_date'] ?? '')),
            'employee_department' => $department,
        ];

        $errors = Employee_Validation::validate_employee_fields($data);

        if (!empty($errors)) {

            $key = 'employee_validation_errors_' . get_current_user_id();

            set_transient($key, $errors, 30);

            if ($post->post_status === 'publish') {

                remove_action('save_post_employee', [$this, 'save_employee_fields']);

                wp_update_post([
                    'ID' => $post_id,
                    'post_status' => 'draft'
                ]);

                add_action('save_post_employee', [$this, 'save_employee_fields']);
            }

            return;
        }

        $fields = [
            'employee_email' => '_employee_email',
            'employee_phone' => '_employee_phone',
            'employee_designation' => '_employee_designation',
            'employee_joining_date' => '_employee_joining_date',
        ];

        foreach ($fields as $field => $meta_key) {

            update_post_meta($post_id, $meta_key, $data[$field]);
        }
    }

    // remaining columns names
    public function add_employee_columns($columns)
    {
        $date = $columns['date'];
        unset($columns['date']);

        $columns['employee_email'] = 'Email';
        $columns['employee_phone'] = 'Phone';
        $columns['employee_designation'] = 'Designation';
        $columns['employee_joining_date'] = 'Joining Date';
        $columns['date'] = $date;

        return $columns;
    }

    // displaying the columns values
    public function display_employee_columns($column, $post_id)
    {
        switch ($column) {
            case 'employee_email':
                echo esc_html(get_post_meta($post_id, '_employee_email', true));
                break;

            case 'employee_phone':
                echo esc_html(get_post_meta($post_id, '_employee_phone', true));
                break;

            case 'employee_designation':
                echo esc_html(get_post_meta($post_id, '_employee_designation', true));
                break;

            case 'employee_joining_date':
                echo esc_html(get_post_meta($post_id, '_employee_joining_date', true));
                break;

            case 'employee_department':
                $departments = get_the_terms($post_id, 'employee_department');

                if ($departments && !is_wp_error($departments)) {
                    echo esc_html(implode(', ', wp_list_pluck($departments, 'name')));
                }
                break;
        }
    }
}
