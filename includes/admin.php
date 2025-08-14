<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Admin settings page for Metki Custom
 */
add_action('admin_menu', function () {
    add_menu_page(
        __('Metki', 'metki'),
        __('Metki', 'metki'),
        'manage_options',
        'metki-settings',
        'metki_render_settings_page',
        'dashicons-admin-generic',
        58
    );
});

function metki_render_settings_page() {
    if (!current_user_can('manage_options')) { return; }
    if (isset($_POST['metki_save_settings']) && check_admin_referer('metki_save_settings_nonce')) {
        $opts = [
            'openai_api_key' => sanitize_text_field($_POST['openai_api_key'] ?? ''),
        ];
        update_option('metki_settings', $opts);
        echo '<div class="updated"><p>Settings saved.</p></div>';
    }
    $opts = get_option('metki_settings', ['openai_api_key' => '']);
    ?>
    <div class="wrap">
      <h1>Metki Settings</h1>
      <form method="post">
        <?php wp_nonce_field('metki_save_settings_nonce'); ?>
        <table class="form-table" role="presentation">
          <tr>
            <th scope="row"><label for="openai_api_key">OpenAI API Key</label></th>
            <td><input type="password" name="openai_api_key" id="openai_api_key" value="<?php echo esc_attr($opts['openai_api_key']); ?>" class="regular-text" /></td>
          </tr>
        </table>
        <p class="submit"><button type="submit" name="metki_save_settings" class="button button-primary">Save Changes</button></p>
      </form>
    </div>
    <?php
}