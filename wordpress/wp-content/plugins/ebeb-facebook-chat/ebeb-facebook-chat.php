<?php
/**
 * Plugin Name: EBEB Facebook Messenger Chat
 * Description: Adds a floating Messenger chat button to the site. Configure via Settings → FB Messenger Chat.
 * Version:     2.0.0
 * Author:      EBEB Training Team
 * Text Domain: ebeb-fb-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Admin settings ────────────────────────────────────────────────────────────

add_action( 'admin_menu', function () {
    add_options_page(
        'FB Messenger Chat',
        'FB Messenger Chat',
        'manage_options',
        'ebeb-fb-chat',
        'ebeb_fb_chat_settings_page'
    );
} );

add_action( 'admin_init', function () {
    register_setting( 'ebeb_fb_chat_group', 'ebeb_fb_chat_options', array(
        'sanitize_callback' => 'ebeb_fb_chat_sanitize',
    ) );
} );

function ebeb_fb_chat_sanitize( mixed $input ): array {
    $input = is_array( $input ) ? $input : array();
    return array(
        'enabled'       => ! empty( $input['enabled'] ) ? 1 : 0,
        'page_id'       => sanitize_text_field( $input['page_id']      ?? '' ),
        'page_username' => sanitize_text_field( $input['page_username'] ?? '' ),
        'button_label'  => sanitize_text_field( $input['button_label'] ?? 'Chat with us' ),
        'theme_color'   => sanitize_hex_color( $input['theme_color']   ?? '#FF5A1F' ) ?: '#FF5A1F',
        'position'      => in_array( $input['position'] ?? 'right', array( 'left', 'right' ), true ) ? $input['position'] : 'right',
    );
}

function ebeb_fb_chat_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $opts         = get_option( 'ebeb_fb_chat_options', array() );
    $enabled      = $opts['enabled']       ?? 0;
    $page_id      = $opts['page_id']       ?? '';
    $page_user    = $opts['page_username'] ?? '';
    $btn_label    = $opts['button_label']  ?? 'Chat with us';
    $theme_color  = $opts['theme_color']   ?? '#FF5A1F';
    $position     = $opts['position']      ?? 'right';

    // Build the m.me link for preview
    $mme_target = $page_user ?: $page_id;
    $mme_url    = $mme_target ? 'https://m.me/' . $mme_target : '';
    ?>
    <div class="wrap">
        <h1>Facebook Messenger Chat</h1>

        <?php if ( $enabled && empty( $page_id ) && empty( $page_user ) ) : ?>
        <div class="notice notice-warning"><p><strong>Enter your Facebook Page ID or username</strong> — the button will not appear until it is set.</p></div>
        <?php endif; ?>

        <?php if ( $enabled && $mme_url ) : ?>
        <div class="notice notice-success">
            <p>✅ <strong>Widget is active.</strong>
            Messenger link: <a href="<?php echo esc_url( $mme_url ); ?>" target="_blank"><?php echo esc_html( $mme_url ); ?></a>
            — <em>No domain whitelist or Facebook App required.</em></p>
        </div>
        <?php endif; ?>

        <form method="post" action="options.php">
            <?php settings_fields( 'ebeb_fb_chat_group' ); ?>
            <table class="form-table">
                <tr>
                    <th>Enable Widget</th>
                    <td>
                        <label>
                            <input type="checkbox" name="ebeb_fb_chat_options[enabled]" value="1" <?php checked( 1, $enabled ); ?>>
                            Show the floating Messenger button on all pages
                        </label>
                    </td>
                </tr>
                <tr>
                    <th><label for="fc_page_user">Facebook Page Username</label></th>
                    <td>
                        <input type="text" id="fc_page_user" name="ebeb_fb_chat_options[page_username]"
                               value="<?php echo esc_attr( $page_user ); ?>"
                               class="regular-text" placeholder="e.g. ebebbutchers">
                        <p class="description">The part after <code>facebook.com/</code> in your Page URL. <strong>Recommended</strong> — easier to read than a numeric ID.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="fc_page_id">Facebook Page ID</label></th>
                    <td>
                        <input type="text" id="fc_page_id" name="ebeb_fb_chat_options[page_id]"
                               value="<?php echo esc_attr( $page_id ); ?>"
                               class="regular-text" placeholder="e.g. 960240460512198">
                        <p class="description">Used as fallback if username is not set. Find it: <strong>Facebook Page → About → scroll to bottom → Page ID</strong>.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="fc_btn_label">Button Label</label></th>
                    <td>
                        <input type="text" id="fc_btn_label" name="ebeb_fb_chat_options[button_label]"
                               value="<?php echo esc_attr( $btn_label ); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label for="fc_theme_color">Button Colour</label></th>
                    <td>
                        <input type="color" id="fc_theme_color" name="ebeb_fb_chat_options[theme_color]"
                               value="<?php echo esc_attr( $theme_color ); ?>">
                        <span style="margin-left:8px;color:#666;">Default: EBEB orange (#FF5A1F)</span>
                    </td>
                </tr>
                <tr>
                    <th>Position</th>
                    <td>
                        <label style="margin-right:1.5rem;">
                            <input type="radio" name="ebeb_fb_chat_options[position]" value="right" <?php checked( 'right', $position ); ?>>
                            Bottom Right
                        </label>
                        <label>
                            <input type="radio" name="ebeb_fb_chat_options[position]" value="left" <?php checked( 'left', $position ); ?>>
                            Bottom Left
                        </label>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Save Settings' ); ?>
        </form>

        <?php if ( $mme_url ) : ?>
        <hr>
        <h2>Preview</h2>
        <p style="color:#666;">This is how the button will look on your site:</p>
        <div style="position:relative;height:70px;max-width:300px;">
            <a href="<?php echo esc_url( $mme_url ); ?>" target="_blank"
               style="display:inline-flex;align-items:center;gap:10px;background:<?php echo esc_attr( $theme_color ); ?>;color:#fff;padding:12px 20px;border-radius:50px;font-weight:700;text-decoration:none;font-size:0.95rem;box-shadow:0 4px 18px rgba(0,0,0,0.25);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.929 1.46 5.546 3.75 7.264V22l3.405-1.869c.91.252 1.872.387 2.845.387 5.523 0 10-4.145 10-9.243C22 6.145 17.523 2 12 2zm1.007 12.44l-2.545-2.714-4.967 2.714 5.465-5.8 2.608 2.714 4.904-2.714-5.465 5.8z"/>
                </svg>
                <?php echo esc_html( $btn_label ); ?>
            </a>
        </div>
        <?php endif; ?>

        <hr>
        <h2>How it works</h2>
        <p style="max-width:640px;">
            This plugin uses a <strong>direct <code>m.me</code> link</strong> — clicking the button opens a Messenger conversation
            with your Facebook Page in a new tab. This approach requires <strong>no Facebook App setup, no domain whitelist,
            and works on any domain including localhost and Cloudflare tunnels</strong>.
        </p>
    </div>
    <?php
}

// ── Frontend floating button ──────────────────────────────────────────────────

add_action( 'wp_footer', function () {
    $opts = get_option( 'ebeb_fb_chat_options', array() );

    if ( empty( $opts['enabled'] ) ) {
        return;
    }

    $page_user   = sanitize_text_field( $opts['page_username'] ?? '' );
    $page_id     = sanitize_text_field( $opts['page_id']       ?? '' );
    $mme_target  = $page_user ?: $page_id;

    if ( empty( $mme_target ) ) {
        return;
    }

    $mme_url     = 'https://m.me/' . rawurlencode( $mme_target );
    $btn_label   = esc_html( sanitize_text_field( $opts['button_label'] ?? 'Chat with us' ) );
    $color       = esc_attr( sanitize_hex_color( $opts['theme_color'] ?? '#FF5A1F' ) );
    $side        = ( ( $opts['position'] ?? 'right' ) === 'left' ) ? 'left:24px;right:auto;' : 'right:24px;';
    ?>
    <a id="ebeb-messenger-btn"
       href="<?php echo esc_url( $mme_url ); ?>"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with us on Messenger"
       style="position:fixed;bottom:90px;<?php echo $side; ?>z-index:9999;display:inline-flex;align-items:center;gap:10px;background:<?php echo $color; ?>;color:#fff;padding:13px 22px;border-radius:50px;font-weight:700;font-family:inherit;font-size:0.95rem;text-decoration:none;box-shadow:0 6px 24px rgba(0,0,0,0.3);transition:transform 0.2s ease,box-shadow 0.2s ease;"
       onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 32px rgba(0,0,0,0.4)';"
       onmouseout="this.style.transform='';this.style.boxShadow='0 6px 24px rgba(0,0,0,0.3)';">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.929 1.46 5.546 3.75 7.264V22l3.405-1.869c.91.252 1.872.387 2.845.387 5.523 0 10-4.145 10-9.243C22 6.145 17.523 2 12 2zm1.007 12.44l-2.545-2.714-4.967 2.714 5.465-5.8 2.608 2.714 4.904-2.714-5.465 5.8z"/>
        </svg>
        <?php echo $btn_label; ?>
    </a>
    <?php
} );
