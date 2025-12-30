<?php
/**
 * Plugin Name: Mini Nonce Demo
 * Description: Very small plugin to understand WordPress Nonce (Email form)
 * Version: 1.0.0
 * Author: Muslim Khan
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Mini_Nonce_Demo {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_post_mini_nonce_submit', array( $this, 'handle_submit' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_style' ) );
    }

    // 🔹 Admin Menu
    public function add_menu() {
        add_menu_page(
            'Mini Nonce',
            'Mini Nonce',
            'manage_options',
            'mini-nonce',
            array( $this, 'admin_page' ),
            'dashicons-shield'
        );
    }

    // 🔹 Admin Page (Form + Nonce)
    public function admin_page() {
        ?>
        <div class="wrap mini-nonce">
            <h2>Mini Nonce Demo (Email Only)</h2>

            <?php if ( isset( $_GET['success'] ) ) : ?>
                <p class="success">✅ Nonce verified – Safe request</p>
            <?php endif; ?>

            <?php if ( isset( $_GET['error'] ) ) : ?>
                <p class="error">❌ Invalid or missing nonce – Request blocked</p>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                
                <!-- Action name -->
                <input type="hidden" name="action" value="mini_nonce_submit">

                <!-- 🔐 NONCE FIELD -->
                <?php wp_nonce_field( 'mini_nonce_action', 'mini_nonce' ); ?>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter email"
                    required
                >
                <br><br>

                <input type="submit" class="button button-primary" value="Submit">
            </form>
        </div>
        <?php
    }

    // 🔹 Form Submit Handler (Nonce Verify)
    public function handle_submit() {

        // 🔍 NONCE CHECK
        if (
            ! isset( $_POST['mini_nonce'] ) ||
            ! wp_verify_nonce( $_POST['mini_nonce'], 'mini_nonce_action' )
        ) {
            wp_redirect( admin_url( 'admin.php?page=mini-nonce&error=1' ) );
            exit;
        }

        // ✔ Optional: sanitize email (learning purpose)
        $email = sanitize_email( $_POST['email'] );

        // (এখানে চাইলে DB save / email send করা যাবে)

        wp_redirect( admin_url( 'admin.php?page=mini-nonce&success=1' ) );
        exit;
    }

    // 🔹 CSS Enqueue
    public function enqueue_style() {
        wp_enqueue_style(
            'mini-nonce-style',
            plugin_dir_url( __FILE__ ) . 'style.css',
            array(),
            '1.0.0'
        );
    }
}

// Init plugin
new Mini_Nonce_Demo();
