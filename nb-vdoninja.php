<?php
/**
 * Plugin Name: NB VDO.Ninja
 * Description: Embed VDO.Ninja streams in WordPress. Visual shortcode builder with 100+ clickable options.
 * Version: 4.1.0
 * Author: Orange Jeff
 * Author URI: https://netbound.ca
 * License: GPL v2 or later
 *
 * Version 4.1.0 - 2025-12-22 - Added [nb_openmic] shortcode for instant voice chat rooms
 * Version 4.0.0 - 2025-12-22 - Complete UI rebuild: categorized options, tooltips, v28 notification features
 * Version 3.1.0 - Previous release
 */

if (!defined('ABSPATH')) exit;

// ============================================================================
// NETBOUND SHARED MENU SYSTEM v2.1.0
// ============================================================================
if (!defined('NB_SHARED_MENU_VERSION')) {
    define('NB_SHARED_MENU_VERSION', '2.1.0');

    global $nb_registered_plugins;
    if (!isset($nb_registered_plugins)) {
        $nb_registered_plugins = array();
    }

    function nb_get_all_plugins() {
        return array(
            'nb-critical-block' => array('name' => 'NB Critical Block', 'description' => 'Fail-safe recovery toolkit - auto-restores functions.php on fatal errors, maintenance mode control.', 'icon' => 'dashicons-shield', 'url' => 'https://netbound.ca/plugins/critical-block'),
            'nb-camera' => array('name' => 'NB Camera', 'description' => 'Front-end webcam capture for photos and videos. Saves to Media Library.', 'icon' => 'dashicons-camera', 'url' => 'https://netbound.ca/plugins/nb-camera'),
            'nb-snapshot' => array('name' => 'NB Snapshot', 'description' => 'Quick webcam snapshots for profile pictures and featured images.', 'icon' => 'dashicons-camera-alt', 'url' => 'https://netbound.ca/plugins/nb-snapshot'),
            'nb-shortcode-sync' => array('name' => 'NB Local Transfer', 'description' => 'Multi-purpose file transfer. Sync shortcodes or upload directly to Media Library.', 'icon' => 'dashicons-update', 'url' => 'https://netbound.ca/plugins/local-transfer'),
            'nb-vdoninja' => array('name' => 'NB VDO.Ninja', 'description' => 'Embed VDO.Ninja streams in WordPress for control rooms and live streaming.', 'icon' => 'dashicons-video-alt3', 'url' => 'https://netbound.ca/plugins/vdoninja'),
            'nb-file-sync' => array('name' => 'NB File Sync', 'description' => 'Windows desktop app connector for syncing files to WordPress.', 'icon' => 'dashicons-download', 'url' => 'https://netbound.ca/plugins/file-sync'),
            'nb-social-stream-ninja' => array('name' => 'NB Social Stream Ninja', 'description' => 'Display live chat overlays from YouTube, Twitch, Facebook, and Restream.', 'icon' => 'dashicons-format-chat', 'url' => 'https://netbound.ca/plugins/social-stream-ninja'),
        );
    }

    function nb_register_plugin($slug, $name, $desc = '', $version = '1.0', $icon = 'dashicons-admin-generic', $menu_slug = '') {
        global $nb_registered_plugins;
        $nb_registered_plugins[$slug] = array('name' => $name, 'description' => $desc, 'version' => $version, 'icon' => $icon, 'menu_slug' => $menu_slug ?: $slug);
    }

    function nb_create_parent_menu() {
        global $admin_page_hooks;
        if (isset($admin_page_hooks['nb_netbound_tools'])) return;
        add_menu_page('NetBound Tools', 'NetBound Tools', 'manage_options', 'nb_netbound_tools', 'nb_render_index_page', 'dashicons-shield', 80);
        add_submenu_page('nb_netbound_tools', 'NetBound Tools', 'All Tools', 'manage_options', 'nb_netbound_tools', 'nb_render_index_page');
    }
    add_action('admin_menu', 'nb_create_parent_menu', 5);

    function nb_render_index_page() {
        global $nb_registered_plugins;
        $all_plugins = nb_get_all_plugins();
        $installed = count($nb_registered_plugins);
        $available = count($all_plugins) - $installed;
        ?>
        <div class="wrap">
            <h1><span class="dashicons dashicons-shield" style="font-size:30px;margin-right:10px;"></span> NetBound Tools</h1>
            <p style="font-size:14px;color:#666;">Your WordPress toolkit by <a href="https://netbound.ca" target="_blank">NetBound.ca</a> — <?php echo $installed; ?> installed<?php if($available > 0) echo ", $available more available"; ?></p>
            <?php if (!empty($nb_registered_plugins)): ?>
            <h2 style="margin-top:30px;border-bottom:1px solid #ccc;padding-bottom:10px;">✅ Installed</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;margin-top:20px;">
                <?php foreach ($nb_registered_plugins as $slug => $p): ?>
                <div class="card" style="margin:0;padding:20px;border-left:4px solid #00a32a;">
                    <h2 style="margin-top:0;display:flex;align-items:center;gap:10px;"><span class="dashicons <?php echo esc_attr($p['icon']); ?>" style="font-size:24px;color:#00a32a;"></span><?php echo esc_html($p['name']); ?></h2>
                    <p style="color:#666;min-height:40px;"><?php echo esc_html($p['description']); ?></p>
                    <p style="margin-bottom:0;"><span style="color:#00a32a;font-size:12px;">✓ v<?php echo esc_html($p['version']); ?></span><?php if(!empty($p['menu_slug'])): ?><a href="<?php echo esc_url(admin_url('admin.php?page='.$p['menu_slug'])); ?>" class="button button-primary" style="float:right;">Open →</a><?php endif; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="card" style="margin-top:30px;padding:20px;background:#f0f6fc;border-left:4px solid #2271b1;">
                <h2 style="margin-top:0;">🛡️ About NetBound Tools</h2>
                <p>WordPress plugins by <a href="https://netbound.ca" target="_blank">netbound.ca</a>.</p>
            </div>
        </div>
        <?php
    }

    function nb_get_parent_slug() { return 'nb_netbound_tools'; }
}

// Register Plugin
nb_register_plugin('nb-vdoninja', 'NB VDO.Ninja', 'Visual shortcode builder for VDO.Ninja streams with 100+ options.', '4.1.0', 'dashicons-video-alt3', 'nb_vdoninja_settings');

// ============================================================================
// MAIN PLUGIN
// ============================================================================

class NB_VDONinja {
    const OPTION_KEY = 'nb_vdoninja_options';

    public function __construct() {
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_menu', [$this, 'add_menu_page'], 20);

        // Universal Shortcode
        add_shortcode('nb_vdoninja', [$this, 'shortcode_handler']);

        // Open Mic Room - instant voice chat
        add_shortcode('nb_openmic', [$this, 'shortcode_openmic']);

        // Legacy Shortcodes (mapped to universal)
        add_shortcode('nb_vdoninja_single', [$this, 'shortcode_legacy_single']);
        add_shortcode('nb_vdoninja_scene', [$this, 'shortcode_legacy_scene']);
        add_shortcode('nb_vdoninja_popup', [$this, 'shortcode_legacy_popup']);
    }

    public function add_menu_page() {
        $parent_slug = function_exists('nb_get_parent_slug') ? nb_get_parent_slug() : 'options-general.php';
        add_submenu_page($parent_slug, 'NB VDO.Ninja', 'VDO.Ninja', 'manage_options', 'nb_vdoninja_settings', [$this, 'render_admin_page']);
    }

    public function register_settings() {
        register_setting(self::OPTION_KEY, self::OPTION_KEY);
    }

    public function get_options() {
        $defaults = [
            'room_id' => '', // Default Room ID
            'password' => '', // Default Password
        ];
        return wp_parse_args(get_option(self::OPTION_KEY, []), $defaults);
    }

    /**
     * Main [nb_vdoninja] Shortcode Handler
     * Now supports ANY vdo.ninja parameter dynamically
     */
    public function shortcode_handler($atts) {
        $opts = $this->get_options();
        $atts = (array) $atts; // Ensure array

        // 1. Merge defaults
        if(empty($atts['room']) && !empty($opts['room_id'])) {
            $atts['room'] = $opts['room_id'];
        }
        if(empty($atts['password']) && !empty($opts['password'])) {
            $atts['password'] = $opts['password'];
        }

        // 2. Separate wrapper params from URL params
        $width = isset($atts['width']) ? $atts['width'] : '100%';
        $height = isset($atts['height']) ? $atts['height'] : '56.25%';
        $css_class = isset($atts['css_class']) ? $atts['css_class'] : '';
        $style_attr = isset($atts['style']) ? $atts['style'] : '';

        // Exclude wrapper params from URL
        $exclude = ['width', 'height', 'css_class', 'style'];
        $url_params = [];

        foreach($atts as $key => $value) {
            // Skip numeric keys (non-named attributes)
            if(is_int($key)) continue;

            if(!in_array($key, $exclude) && $value !== '') {
                // VDO.Ninja parameters usually act as boolean flags (key=true or just key)
                // or key=value. HTTP query requires key=value.
                // We pass exactly what user provided.
                $url_params[$key] = $value;
            }
        }

        // Build URL
        $base_url = 'https://vdo.ninja/';
        $query_string = http_build_query($url_params);
        $src = $base_url . '?' . $query_string;

        // Render Iframe
        $height_css = '';
        $iframe_height = '';

        // Handle responsive aspect ratio if height ends in %
        if (strpos($height, '%') !== false) {
             $height_css = 'padding-bottom: ' . esc_attr($height) . '; height: 0;';
             $iframe_height = '100%';
        } else {
             $height_css = 'height: ' . esc_attr($height) . ';';
             $iframe_height = esc_attr($height);
        }

        return sprintf(
            '<div class="nb-vdo-container %s" style="position: relative; overflow: hidden; width: %s; %s background: #000; %s">
                <iframe src="%s" style="position: absolute; top: 0; left: 0; width: 100%%; height: %s; border: 0;" allow="autoplay;camera;microphone;fullscreen;display-capture;midi;geolocation;"></iframe>
            </div>',
            esc_attr($css_class),
            esc_attr($width),
            $height_css,
            esc_attr($style_attr),
            esc_url($src),
            $iframe_height
        );
    }

    // Legacy Wrappers
    public function shortcode_legacy_single($atts) {
        return $this->shortcode_handler(array_merge(['scene' => '1'], (array)$atts));
    }
    public function shortcode_legacy_scene($atts) {
        return $this->shortcode_handler(array_merge(['scene' => '1'], (array)$atts));
    }
    public function shortcode_legacy_popup($atts) {
        $opts = $this->get_options();
        $url = 'https://vdo.ninja/?room=' . $opts['room_id'];
        return '<a href="' . esc_url($url) . '" target="_blank" class="button">Open Room</a>';
    }

    /**
     * [nb_openmic] - Instant voice chat room
     * Drop this shortcode on any page for instant voice chat - no login required
     *
     * Usage: [nb_openmic room="gaming-voice"]
     * Options:
     *   room="name"     - Room name (required or uses default)
     *   password="xxx"  - Optional room password
     *   video="true"    - Enable video (default: audio only)
     *   style="minimal" - minimal, compact, or full (default: minimal)
     *   label="Join Voice Chat" - Button text
     *   color="#4CAF50" - Button/theme color
     */
    public function shortcode_openmic($atts) {
        $opts = $this->get_options();

        $atts = shortcode_atts([
            'room' => $opts['room_id'] ?: 'openmic-' . get_current_blog_id(),
            'password' => $opts['password'] ?: '',
            'video' => 'false',
            'style' => 'minimal',  // minimal, compact, full
            'label' => 'Join Voice Chat',
            'color' => '#4CAF50',
            'width' => '100%',
            'height' => 'auto',
        ], $atts, 'nb_openmic');

        // Generate a unique push ID for this user (session-based)
        $push_id = 'user_' . substr(md5(session_id() . $_SERVER['REMOTE_ADDR'] . time()), 0, 8);

        // Build VDO.Ninja URL with optimal voice chat settings
        $vdo_params = [
            'room' => sanitize_title($atts['room']),
            'push' => $push_id,
            'autostart' => 'true',
            'aec' => 'true',        // Echo cancellation
            'denoise' => 'true',    // Noise suppression
            'autogain' => 'true',   // Auto volume leveling
            'stereo' => 'false',    // Mono is fine for voice
            'audiobitrate' => '32', // Lower bitrate for voice
        ];

        // Add password if set
        if (!empty($atts['password'])) {
            $vdo_params['password'] = $atts['password'];
        }

        // Video or audio-only
        if ($atts['video'] !== 'true') {
            $vdo_params['novideo'] = 'true';
        }

        // Style variations
        switch ($atts['style']) {
            case 'minimal':
                $vdo_params['cleanish'] = 'true';
                $vdo_params['hideheader'] = 'true';
                break;
            case 'compact':
                $vdo_params['cleanish'] = 'true';
                break;
            case 'full':
                // Keep full UI
                break;
        }

        $vdo_url = 'https://vdo.ninja/?' . http_build_query($vdo_params);

        // Generate unique ID for this instance
        $widget_id = 'nb-openmic-' . substr(md5($atts['room'] . rand()), 0, 6);
        $color = esc_attr($atts['color']);
        $label = esc_html($atts['label']);
        $room_display = esc_html($atts['room']);

        // Determine height based on style
        $container_height = $atts['height'];
        if ($container_height === 'auto') {
            $container_height = ($atts['video'] === 'true') ? '300px' : '120px';
        }

        ob_start();
        ?>
        <div id="<?php echo $widget_id; ?>" class="nb-openmic-widget" style="width: <?php echo esc_attr($atts['width']); ?>;">
            <style>
                #<?php echo $widget_id; ?> {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                }
                #<?php echo $widget_id; ?> .nb-openmic-inactive {
                    background: linear-gradient(135deg, <?php echo $color; ?> 0%, <?php echo $this->adjust_brightness($color, -20); ?> 100%);
                    border-radius: 8px;
                    padding: 20px;
                    text-align: center;
                    color: #fff;
                }
                #<?php echo $widget_id; ?> .nb-openmic-btn {
                    background: rgba(255,255,255,0.2);
                    border: 2px solid rgba(255,255,255,0.5);
                    color: #fff;
                    padding: 12px 30px;
                    font-size: 16px;
                    font-weight: 600;
                    border-radius: 25px;
                    cursor: pointer;
                    transition: all 0.2s;
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                }
                #<?php echo $widget_id; ?> .nb-openmic-btn:hover {
                    background: rgba(255,255,255,0.3);
                    transform: scale(1.05);
                }
                #<?php echo $widget_id; ?> .nb-openmic-room {
                    font-size: 12px;
                    opacity: 0.8;
                    margin-top: 10px;
                }
                #<?php echo $widget_id; ?> .nb-openmic-active {
                    background: #1a1a1a;
                    border-radius: 8px;
                    overflow: hidden;
                    position: relative;
                }
                #<?php echo $widget_id; ?> .nb-openmic-frame {
                    width: 100%;
                    height: <?php echo esc_attr($container_height); ?>;
                    border: 0;
                }
                #<?php echo $widget_id; ?> .nb-openmic-controls {
                    background: #2a2a2a;
                    padding: 10px 15px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                #<?php echo $widget_id; ?> .nb-openmic-status {
                    color: #4CAF50;
                    font-size: 13px;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                }
                #<?php echo $widget_id; ?> .nb-openmic-status::before {
                    content: '';
                    width: 8px;
                    height: 8px;
                    background: #4CAF50;
                    border-radius: 50%;
                    animation: nb-pulse 1.5s infinite;
                }
                @keyframes nb-pulse {
                    0%, 100% { opacity: 1; }
                    50% { opacity: 0.5; }
                }
                #<?php echo $widget_id; ?> .nb-openmic-leave {
                    background: #dc3545;
                    border: none;
                    color: #fff;
                    padding: 6px 15px;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 13px;
                }
                #<?php echo $widget_id; ?> .nb-openmic-leave:hover {
                    background: #c82333;
                }
            </style>

            <!-- Inactive State - Join Button -->
            <div class="nb-openmic-inactive" id="<?php echo $widget_id; ?>-inactive">
                <button class="nb-openmic-btn" onclick="nbOpenMicJoin_<?php echo $widget_id; ?>()">
                    🎤 <?php echo $label; ?>
                </button>
                <div class="nb-openmic-room">Room: <?php echo $room_display; ?></div>
            </div>

            <!-- Active State - Voice Chat -->
            <div class="nb-openmic-active" id="<?php echo $widget_id; ?>-active" style="display:none;">
                <iframe
                    id="<?php echo $widget_id; ?>-frame"
                    class="nb-openmic-frame"
                    allow="autoplay;camera;microphone;fullscreen;display-capture"
                ></iframe>
                <div class="nb-openmic-controls">
                    <span class="nb-openmic-status">Connected to <?php echo $room_display; ?></span>
                    <button class="nb-openmic-leave" onclick="nbOpenMicLeave_<?php echo $widget_id; ?>()">Leave</button>
                </div>
            </div>

            <script>
            function nbOpenMicJoin_<?php echo $widget_id; ?>() {
                document.getElementById('<?php echo $widget_id; ?>-inactive').style.display = 'none';
                document.getElementById('<?php echo $widget_id; ?>-active').style.display = 'block';
                document.getElementById('<?php echo $widget_id; ?>-frame').src = '<?php echo esc_url($vdo_url); ?>';
            }
            function nbOpenMicLeave_<?php echo $widget_id; ?>() {
                document.getElementById('<?php echo $widget_id; ?>-frame').src = '';
                document.getElementById('<?php echo $widget_id; ?>-active').style.display = 'none';
                document.getElementById('<?php echo $widget_id; ?>-inactive').style.display = 'block';
            }
            </script>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Helper: Adjust color brightness
     */
    private function adjust_brightness($hex, $percent) {
        $hex = ltrim($hex, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = max(0, min(255, $r + ($r * $percent / 100)));
        $g = max(0, min(255, $g + ($g * $percent / 100)));
        $b = max(0, min(255, $b + ($b * $percent / 100)));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    public function render_admin_page() {
        $opts = $this->get_options();
        ?>
        <style>
            .nb-vdo-wrap { max-width: 1400px; }
            .nb-vdo-grid { display: grid; grid-template-columns: 1fr 400px; gap: 20px; margin-top: 20px; }
            @media (max-width: 1200px) { .nb-vdo-grid { grid-template-columns: 1fr; } }

            .nb-vdo-categories { display: flex; flex-direction: column; gap: 15px; }
            .nb-vdo-category { background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
            .nb-vdo-category-header {
                background: linear-gradient(135deg, #2271b1 0%, #135e96 100%);
                color: #fff; padding: 12px 15px; cursor: pointer;
                display: flex; justify-content: space-between; align-items: center;
                font-weight: 600; font-size: 14px;
            }
            .nb-vdo-category-header:hover { background: linear-gradient(135deg, #135e96 0%, #0a4b78 100%); }
            .nb-vdo-category-header .dashicons { font-size: 18px; margin-right: 8px; }
            .nb-vdo-category-body { padding: 15px; display: none; }
            .nb-vdo-category.open .nb-vdo-category-body { display: block; }
            .nb-vdo-category-header .toggle-icon { transition: transform 0.2s; }
            .nb-vdo-category.open .toggle-icon { transform: rotate(180deg); }

            .nb-vdo-options { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px; }
            .nb-vdo-option {
                display: flex; align-items: center; gap: 8px;
                padding: 8px 10px; background: #f9f9f9; border-radius: 4px;
                cursor: pointer; transition: all 0.15s;
                border: 1px solid transparent;
            }
            .nb-vdo-option:hover { background: #e8f4fc; border-color: #2271b1; }
            .nb-vdo-option.selected { background: #d4edda; border-color: #28a745; }
            .nb-vdo-option input[type="checkbox"] { margin: 0; cursor: pointer; }
            .nb-vdo-option label { cursor: pointer; font-size: 13px; flex: 1; }
            .nb-vdo-option .nb-tip {
                color: #999; font-size: 11px; cursor: help;
                border-bottom: 1px dotted #999;
            }

            .nb-vdo-inputs { margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; }
            .nb-vdo-inputs label { display: block; margin-bottom: 10px; }
            .nb-vdo-inputs label strong { display: block; font-size: 12px; color: #666; margin-bottom: 3px; }
            .nb-vdo-inputs input, .nb-vdo-inputs select { width: 100%; padding: 6px 10px; }
            .nb-vdo-input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

            .nb-vdo-output { position: sticky; top: 40px; }
            .nb-vdo-output-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; }
            .nb-vdo-output textarea {
                width: 100%; font-family: monospace; font-size: 12px;
                background: #1e1e1e; color: #9cdcfe; border: none; border-radius: 4px;
                padding: 15px; resize: vertical;
            }
            .nb-vdo-copy-btn {
                width: 100%; padding: 12px; font-size: 14px; margin-top: 10px;
                background: #28a745; border-color: #28a745; color: #fff;
            }
            .nb-vdo-copy-btn:hover { background: #218838; border-color: #218838; color: #fff; }

            .nb-vdo-preview { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
            .nb-vdo-preview-link {
                display: block; text-align: center; padding: 10px;
                background: #f0f6fc; border: 1px solid #2271b1; border-radius: 4px;
                text-decoration: none; color: #2271b1;
            }
            .nb-vdo-preview-link:hover { background: #2271b1; color: #fff; }
            .nb-vdo-preview-url { font-size: 11px; color: #999; word-break: break-all; margin-top: 10px; }

            .nb-vdo-presets { margin-bottom: 15px; }
            .nb-vdo-presets button { margin-right: 5px; margin-bottom: 5px; }

            .nb-vdo-defaults { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
            .nb-vdo-defaults h3 { margin-top: 0; }
            .nb-vdo-defaults-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

            .nb-count {
                background: #28a745; color: #fff; padding: 2px 8px;
                border-radius: 10px; font-size: 11px; margin-left: 8px;
            }
            .nb-new {
                background: #dc3545; color: #fff; padding: 1px 6px;
                border-radius: 3px; font-size: 9px; margin-left: 5px; vertical-align: middle;
            }
        </style>

        <div class="wrap nb-vdo-wrap">
            <h1><span class="dashicons dashicons-video-alt3" style="font-size:30px; color:#2271b1; margin-right:10px;"></span> VDO.Ninja Shortcode Builder</h1>
            <p>Build your VDO.Ninja embed by clicking options. Shortcode updates live as you select.</p>

            <!-- Global Defaults -->
            <form method="post" action="options.php">
                <?php settings_fields(self::OPTION_KEY); ?>
                <div class="nb-vdo-defaults">
                    <h3>🔧 Default Settings (saved)</h3>
                    <div class="nb-vdo-defaults-grid">
                        <label><strong>Default Room ID:</strong>
                            <input type="text" name="<?php echo self::OPTION_KEY; ?>[room_id]" value="<?php echo esc_attr($opts['room_id']); ?>" id="global_room_id" placeholder="myroom">
                        </label>
                        <label><strong>Default Password:</strong>
                            <input type="text" name="<?php echo self::OPTION_KEY; ?>[password]" value="<?php echo esc_attr($opts['password']); ?>" id="global_password" placeholder="optional">
                        </label>
                    </div>
                    <?php submit_button('Save Defaults', 'secondary', 'submit', false); ?>
                </div>
            </form>

            <div class="nb-vdo-grid">
                <!-- Left: Options Categories -->
                <div class="nb-vdo-categories">

                    <!-- PRESETS -->
                    <div class="nb-vdo-presets">
                        <strong>Quick Presets:</strong>
                        <button type="button" class="button" onclick="applyPreset('obs')">📺 OBS Capture</button>
                        <button type="button" class="button" onclick="applyPreset('guest')">🎤 Guest Camera</button>
                        <button type="button" class="button" onclick="applyPreset('director')">🎬 Director View</button>
                        <button type="button" class="button" onclick="applyPreset('kiosk')">🖥️ Kiosk/Display</button>
                        <button type="button" class="button" onclick="clearAll()">🗑️ Clear All</button>
                    </div>

                    <!-- NOTIFICATIONS (NEW in v28!) -->
                    <div class="nb-vdo-category open">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-bell"></span> Notifications & Alerts <span class="nb-new">v28</span></span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('poke', 'Browser notification on join', 'Get desktop notification when someone joins'); ?>
                                <?php echo $this->render_option('knocktone', 'Knock sound effect', 'Audio alert for waiting room activity'); ?>
                                <?php echo $this->render_option('testtone', 'Test tone on connect', 'Play tone when connection established'); ?>
                                <?php echo $this->render_option('notify', 'Visual notification', 'Show on-screen notification'); ?>
                                <?php echo $this->render_option('beep', 'Beep on activity', 'Short beep for events'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- WAITING ROOM / APPROVAL (v28) -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-groups"></span> Waiting Room & Approval <span class="nb-new">v28</span></span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('forcehold', 'Force hold guests', 'Hold all guests in waiting room'); ?>
                                <?php echo $this->render_option('forceholdwithvideo', 'Hold with video preview', 'See guest video while holding'); ?>
                                <?php echo $this->render_option('approvepopup', 'Approval popup', 'Show popup to approve/reject guests'); ?>
                                <?php echo $this->render_option('holdaliases', 'Hold by name', 'Hold guests matching certain names'); ?>
                                <?php echo $this->render_option('queue', 'Queue mode', 'Guests wait in order'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- CORE IDENTIFICATION -->
                    <div class="nb-vdo-category open">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-admin-network"></span> Room & Identity</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-input-grid">
                                <label><strong>Room ID</strong>
                                    <input type="text" id="gen_room" placeholder="Uses default if empty">
                                </label>
                                <label><strong>Password</strong>
                                    <input type="text" id="gen_password" placeholder="Room password">
                                </label>
                                <label><strong>Push ID (your stream)</strong>
                                    <input type="text" id="gen_push" placeholder="MyCam1">
                                </label>
                                <label><strong>View ID (watch stream)</strong>
                                    <input type="text" id="gen_view" placeholder="abc123">
                                </label>
                                <label><strong>Scene ID</strong>
                                    <input type="text" id="gen_scene" placeholder="1, 2, etc">
                                </label>
                                <label><strong>Label/Name</strong>
                                    <input type="text" id="gen_label" placeholder="Display name">
                                </label>
                            </div>
                            <div class="nb-vdo-options" style="margin-top:15px;">
                                <?php echo $this->render_option('director', 'Director mode', 'Full control of room'); ?>
                                <?php echo $this->render_option('codirector', 'Co-Director', 'Assistant director privileges'); ?>
                                <?php echo $this->render_option('solo', 'Solo view', 'Show only one stream at a time'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- VIDEO QUALITY -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-format-video"></span> Video Quality</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-input-grid">
                                <label><strong>Video Bitrate (kbps)</strong>
                                    <input type="number" id="gen_bitrate" placeholder="2500">
                                </label>
                                <label><strong>Quality Preset</strong>
                                    <select id="gen_quality">
                                        <option value="">Default</option>
                                        <option value="0">0 - Lowest</option>
                                        <option value="1">1 - Low</option>
                                        <option value="2">2 - Good (default)</option>
                                        <option value="3">3 - High</option>
                                        <option value="4k">4K Ultra</option>
                                    </select>
                                </label>
                                <label><strong>Width</strong>
                                    <input type="number" id="gen_width_px" placeholder="1920">
                                </label>
                                <label><strong>Height</strong>
                                    <input type="number" id="gen_height_px" placeholder="1080">
                                </label>
                                <label><strong>Framerate</strong>
                                    <input type="number" id="gen_fps" placeholder="30">
                                </label>
                                <label><strong>Scale %</strong>
                                    <input type="number" id="gen_scale" placeholder="100">
                                </label>
                            </div>
                            <div class="nb-vdo-options" style="margin-top:15px;">
                                <?php echo $this->render_option('hd', 'HD Mode (720p)', 'Force 720p resolution'); ?>
                                <?php echo $this->render_option('fullhd', 'Full HD (1080p)', 'Force 1080p resolution'); ?>
                                <?php echo $this->render_option('h264', 'Force H.264', 'Most compatible codec'); ?>
                                <?php echo $this->render_option('vp8', 'Force VP8', 'Legacy codec'); ?>
                                <?php echo $this->render_option('vp9', 'Force VP9', 'Better compression'); ?>
                                <?php echo $this->render_option('av1', 'Force AV1', 'Best compression, newer'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- VIDEO DISPLAY -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-visibility"></span> Video Display</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('mirror', 'Mirror video', 'Flip horizontally'); ?>
                                <?php echo $this->render_option('flip', 'Flip video', 'Flip vertically'); ?>
                                <?php echo $this->render_option('mirroroutput', 'Mirror output', 'Mirror the program feed (v28)'); ?>
                                <?php echo $this->render_option('flipoutput', 'Flip output', 'Flip the program feed (v28)'); ?>
                                <?php echo $this->render_option('rotate', 'Rotate 90°', 'Rotate video 90 degrees'); ?>
                                <?php echo $this->render_option('cover', 'Cover (crop)', 'Fill frame, crop edges'); ?>
                                <?php echo $this->render_option('contain', 'Contain (fit)', 'Fit entire video, letterbox'); ?>
                                <?php echo $this->render_option('letterbox', 'Letterbox', 'Black bars if needed'); ?>
                                <?php echo $this->render_option('fillmode', 'Fill mode', 'Stretch to fill'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- AUDIO -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-microphone"></span> Audio Settings</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-input-grid">
                                <label><strong>Audio Bitrate (kbps)</strong>
                                    <input type="number" id="gen_audiobitrate" placeholder="128">
                                </label>
                                <label><strong>Volume (0-200)</strong>
                                    <input type="number" id="gen_volume" placeholder="100">
                                </label>
                                <label><strong>Buffer (ms)</strong>
                                    <input type="number" id="gen_buffer" placeholder="0">
                                </label>
                                <label><strong>Mic Panning (0-180) <span class="nb-new">v28</span></strong>
                                    <input type="number" id="gen_micpanning" placeholder="90 = center">
                                </label>
                            </div>
                            <div class="nb-vdo-options" style="margin-top:15px;">
                                <?php echo $this->render_option('stereo', 'Stereo audio', '2-channel audio'); ?>
                                <?php echo $this->render_option('proaudio', 'Pro Audio', 'Disable all processing'); ?>
                                <?php echo $this->render_option('aec', 'Echo cancellation', 'Remove echo'); ?>
                                <?php echo $this->render_option('denoise', 'Noise suppression', 'Reduce background noise'); ?>
                                <?php echo $this->render_option('autogain', 'Auto gain', 'Automatic volume leveling'); ?>
                                <?php echo $this->render_option('compressor', 'Compressor', 'Dynamic range compression'); ?>
                                <?php echo $this->render_option('lowcut', 'Low cut filter', 'Remove rumble/bass'); ?>
                                <?php echo $this->render_option('mute', 'Start muted', 'Begin with audio off'); ?>
                                <?php echo $this->render_option('noaudio', 'No audio', 'Video only stream'); ?>
                                <?php echo $this->render_option('novideo', 'No video', 'Audio only stream'); ?>
                                <?php echo $this->render_option('audiometer', 'Show meter', 'Display audio level'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- UI & CLEAN MODE -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-art"></span> UI & Appearance</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('clean', 'Clean output', 'Remove all UI for OBS'); ?>
                                <?php echo $this->render_option('cleanish', 'Cleanish', 'Minimal UI'); ?>
                                <?php echo $this->render_option('transparent', 'Transparent BG', 'See-through background'); ?>
                                <?php echo $this->render_option('chroma', 'Chroma key BG', 'Green screen background'); ?>
                                <?php echo $this->render_option('hideheader', 'Hide header', 'No top bar'); ?>
                                <?php echo $this->render_option('nocontrols', 'No controls', 'Hide all buttons'); ?>
                                <?php echo $this->render_option('nocursor', 'Hide cursor', 'No mouse pointer'); ?>
                                <?php echo $this->render_option('showlabels', 'Show labels', 'Display stream names'); ?>
                                <?php echo $this->render_option('darkmode', 'Dark mode', 'Dark UI theme'); ?>
                                <?php echo $this->render_option('lightmode', 'Light mode', 'Light UI theme'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- NETWORK / CHUNKED (v28) -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-cloud"></span> Network & Reliability <span class="nb-new">v28</span></span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-input-grid">
                                <label><strong>Chunk Profile</strong>
                                    <select id="gen_chunkprofile">
                                        <option value="">Default</option>
                                        <option value="mobile">Mobile (low bandwidth)</option>
                                        <option value="balanced">Balanced</option>
                                        <option value="desktop">Desktop (high quality)</option>
                                    </select>
                                </label>
                                <label><strong>Timeout (ms)</strong>
                                    <input type="number" id="gen_timeout" placeholder="10000">
                                </label>
                            </div>
                            <div class="nb-vdo-options" style="margin-top:15px;">
                                <?php echo $this->render_option('chunked', 'Chunked transfer', 'Better for poor connections'); ?>
                                <?php echo $this->render_option('relay', 'Force relay (TURN)', 'Use relay server'); ?>
                                <?php echo $this->render_option('p2p', 'Force P2P', 'Direct peer connection'); ?>
                                <?php echo $this->render_option('tcp', 'Force TCP', 'More reliable, higher latency'); ?>
                                <?php echo $this->render_option('meshcast', 'Meshcast (SFU)', 'Scalable for many viewers'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- AUTOSTART & BEHAVIOR -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-controls-play"></span> Autostart & Behavior</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('autostart', 'Auto-start', 'Begin immediately'); ?>
                                <?php echo $this->render_option('autojoin', 'Auto-join room', 'Join without clicking'); ?>
                                <?php echo $this->render_option('autopublish', 'Auto-publish', 'Start publishing immediately'); ?>
                                <?php echo $this->render_option('autorecord', 'Auto-record', 'Start recording on connect'); ?>
                                <?php echo $this->render_option('autoplay', 'Autoplay video', 'Play video automatically'); ?>
                                <?php echo $this->render_option('permaliases', 'Permanent names', 'Keep same stream IDs'); ?>
                                <?php echo $this->render_option('hidesolo', 'Hide solo button', 'Remove solo option'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- SCREEN SHARE -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-desktop"></span> Screen Share</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('screenshare', 'Enable screen share', 'Allow screen sharing'); ?>
                                <?php echo $this->render_option('screenshare2', 'Secondary screen', 'Second screen share option'); ?>
                                <?php echo $this->render_option('noscreenshare', 'Disable screen share', 'Block screen sharing'); ?>
                                <?php echo $this->render_option('screensharequality', 'High quality screen', 'Better screen resolution'); ?>
                                <?php echo $this->render_option('screensharefps', 'High FPS screen', 'Smoother screen capture'); ?>
                                <?php echo $this->render_option('screenshareaudio', 'Screen audio', 'Include system audio'); ?>
                                <?php echo $this->render_option('displaymediacapture', 'Full display capture', 'Capture entire display'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- CAMERA & SOURCE -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-camera"></span> Camera & Source</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('webcam', 'Force webcam', 'Use camera not screen'); ?>
                                <?php echo $this->render_option('facingmode', 'Front camera', 'Use selfie camera on mobile'); ?>
                                <?php echo $this->render_option('rear', 'Rear camera', 'Use back camera on mobile'); ?>
                                <?php echo $this->render_option('nothumb', 'No thumbnail', 'Skip camera preview'); ?>
                                <?php echo $this->render_option('effects', 'Enable effects', 'Blur, filters, virtual bg'); ?>
                                <?php echo $this->render_option('blur', 'Background blur', 'Blur background'); ?>
                                <?php echo $this->render_option('vbg', 'Virtual background', 'Replace background'); ?>
                                <?php echo $this->render_option('avatar', 'Avatar mode', 'Use avatar instead of video'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- RECORDING -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-video-alt"></span> Recording</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-options">
                                <?php echo $this->render_option('record', 'Enable recording', 'Allow local recording'); ?>
                                <?php echo $this->render_option('autorecord', 'Auto-record', 'Start recording on connect'); ?>
                                <?php echo $this->render_option('recordlocal', 'Record local only', 'Record your own stream'); ?>
                                <?php echo $this->render_option('recordremote', 'Record remote', 'Record incoming streams'); ?>
                                <?php echo $this->render_option('norecord', 'Disable recording', 'Block recording option'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- SECURITY -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-lock"></span> Security</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-input-grid">
                                <label><strong>Room Password</strong>
                                    <input type="text" id="gen_password2" placeholder="Secret password">
                                </label>
                                <label><strong>Hash (encrypted room)</strong>
                                    <input type="text" id="gen_hash" placeholder="Encrypted room ID">
                                </label>
                            </div>
                            <div class="nb-vdo-options" style="margin-top:15px;">
                                <?php echo $this->render_option('secure', 'Secure mode', 'Enhanced security'); ?>
                                <?php echo $this->render_option('e2ee', 'End-to-end encryption', 'Encrypt all streams'); ?>
                                <?php echo $this->render_option('salt', 'Use salt', 'Add entropy to encryption'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- EMBED OPTIONS -->
                    <div class="nb-vdo-category">
                        <div class="nb-vdo-category-header" onclick="toggleCategory(this)">
                            <span><span class="dashicons dashicons-editor-code"></span> WordPress Embed</span>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="nb-vdo-category-body">
                            <div class="nb-vdo-input-grid">
                                <label><strong>Embed Width</strong>
                                    <input type="text" id="gen_embed_width" value="100%" placeholder="100% or 640px">
                                </label>
                                <label><strong>Embed Height</strong>
                                    <input type="text" id="gen_embed_height" value="56.25%" placeholder="56.25% for 16:9">
                                </label>
                                <label><strong>CSS Class</strong>
                                    <input type="text" id="gen_css_class" placeholder="my-video-class">
                                </label>
                                <label><strong>CSS Style</strong>
                                    <input type="text" id="gen_css_style" placeholder="border-radius: 10px;">
                                </label>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right: Output -->
                <div class="nb-vdo-output">
                    <div class="nb-vdo-output-card">
                        <h3 style="margin-top:0;">📋 Generated Shortcode</h3>
                        <textarea id="gen_output" rows="6" readonly>[nb_vdoninja]</textarea>
                        <button type="button" class="button button-primary nb-vdo-copy-btn" onclick="copyShortcode()">
                            📋 Copy Shortcode
                        </button>

                        <div class="nb-vdo-preview">
                            <h4>🔗 Test URL</h4>
                            <a href="#" id="gen_preview_link" target="_blank" class="nb-vdo-preview-link">
                                Open in VDO.Ninja →
                            </a>
                            <p class="nb-vdo-preview-url" id="gen_preview_text"></p>
                        </div>

                        <div style="margin-top:20px; padding-top:15px; border-top:1px solid #eee;">
                            <h4>📊 Selection Summary</h4>
                            <p id="gen_summary" style="color:#666; font-size:13px;">No options selected</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OPEN MIC SHORTCODE -->
            <div class="card" style="margin-top:30px; padding:20px; background:#e8f5e9; border-left:4px solid #4CAF50;">
                <h3 style="margin-top:0;">🎤 Open Mic Shortcode <span style="background:#4CAF50; color:#fff; padding:2px 8px; border-radius:10px; font-size:11px; margin-left:8px;">NEW</span></h3>
                <p>Add instant voice chat to any page - like Discord but with zero setup. No login required!</p>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:15px;">
                    <div>
                        <h4 style="margin-top:0;">Basic Usage</h4>
                        <code style="display:block; background:#1e1e1e; color:#9cdcfe; padding:15px; border-radius:4px; font-size:13px;">
                            [nb_openmic room="gaming"]
                        </code>

                        <h4>With Video</h4>
                        <code style="display:block; background:#1e1e1e; color:#9cdcfe; padding:15px; border-radius:4px; font-size:13px;">
                            [nb_openmic room="party" video="true"]
                        </code>

                        <h4>Custom Button</h4>
                        <code style="display:block; background:#1e1e1e; color:#9cdcfe; padding:15px; border-radius:4px; font-size:13px;">
                            [nb_openmic room="stream" label="🎙️ Join Stream" color="#9C27B0"]
                        </code>
                    </div>

                    <div>
                        <h4 style="margin-top:0;">Options</h4>
                        <table style="width:100%; font-size:13px; border-collapse:collapse;">
                            <tr><td style="padding:5px; border-bottom:1px solid #ccc;"><code>room</code></td><td style="padding:5px; border-bottom:1px solid #ccc;">Room name (required)</td></tr>
                            <tr><td style="padding:5px; border-bottom:1px solid #ccc;"><code>password</code></td><td style="padding:5px; border-bottom:1px solid #ccc;">Optional room password</td></tr>
                            <tr><td style="padding:5px; border-bottom:1px solid #ccc;"><code>video</code></td><td style="padding:5px; border-bottom:1px solid #ccc;">"true" for video chat (default: audio only)</td></tr>
                            <tr><td style="padding:5px; border-bottom:1px solid #ccc;"><code>style</code></td><td style="padding:5px; border-bottom:1px solid #ccc;">"minimal", "compact", or "full"</td></tr>
                            <tr><td style="padding:5px; border-bottom:1px solid #ccc;"><code>label</code></td><td style="padding:5px; border-bottom:1px solid #ccc;">Button text</td></tr>
                            <tr><td style="padding:5px;"><code>color</code></td><td style="padding:5px;">Button color (hex)</td></tr>
                        </table>

                        <h4>Perfect For</h4>
                        <ul style="margin-bottom:0; font-size:13px;">
                            <li>🎮 Gaming communities</li>
                            <li>📚 Study groups</li>
                            <li>🎵 Music jam sessions</li>
                            <li>💬 Support chat rooms</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top:30px; padding:20px; background:#f0f6fc; border-left:4px solid #2271b1;">
                <h3 style="margin-top:0;">💡 Tips</h3>
                <ul style="margin-bottom:0;">
                    <li><strong>OBS Capture:</strong> Use <code>&clean&autostart</code> for cleanest output</li>
                    <li><strong>Notifications:</strong> <code>&poke</code> sends desktop notifications when guests join (v28 feature)</li>
                    <li><strong>Waiting Room:</strong> <code>&forceholdwithvideo</code> lets you preview guests before admitting</li>
                    <li><strong>Pro Audio:</strong> Disables all processing - great for music but requires good environment</li>
                    <li><a href="https://docs.vdo.ninja/" target="_blank">Full VDO.Ninja Documentation →</a></li>
                </ul>
            </div>
        </div>

        <script>
        // All checkbox options
        const checkboxOptions = [
            // Notifications
            'poke', 'knocktone', 'testtone', 'notify', 'beep',
            // Waiting Room
            'forcehold', 'forceholdwithvideo', 'approvepopup', 'holdaliases', 'queue',
            // Room & Identity
            'director', 'codirector', 'solo',
            // Video Quality
            'hd', 'fullhd', 'h264', 'vp8', 'vp9', 'av1',
            // Video Display
            'mirror', 'flip', 'mirroroutput', 'flipoutput', 'rotate', 'cover', 'contain', 'letterbox', 'fillmode',
            // Audio
            'stereo', 'proaudio', 'aec', 'denoise', 'autogain', 'compressor', 'lowcut', 'mute', 'noaudio', 'novideo', 'audiometer',
            // UI & Appearance
            'clean', 'cleanish', 'transparent', 'chroma', 'hideheader', 'nocontrols', 'nocursor', 'showlabels', 'darkmode', 'lightmode',
            // Network
            'chunked', 'relay', 'p2p', 'tcp', 'meshcast',
            // Autostart & Behavior
            'autostart', 'autojoin', 'autopublish', 'autorecord', 'autoplay', 'permaliases', 'hidesolo',
            // Screen Share
            'screenshare', 'screenshare2', 'noscreenshare', 'screensharequality', 'screensharefps', 'screenshareaudio', 'displaymediacapture',
            // Camera & Source
            'webcam', 'facingmode', 'rear', 'nothumb', 'effects', 'blur', 'vbg', 'avatar',
            // Recording
            'record', 'recordlocal', 'recordremote', 'norecord',
            // Security
            'secure', 'e2ee', 'salt'
        ];

        // Text/select inputs that go into shortcode
        const textInputs = {
            'room': 'gen_room',
            'password': 'gen_password',
            'hash': 'gen_hash',
            'push': 'gen_push',
            'view': 'gen_view',
            'scene': 'gen_scene',
            'label': 'gen_label',
            'bitrate': 'gen_bitrate',
            'quality': 'gen_quality',
            'width': 'gen_width_px',
            'height': 'gen_height_px',
            'fps': 'gen_fps',
            'scale': 'gen_scale',
            'audiobitrate': 'gen_audiobitrate',
            'volume': 'gen_volume',
            'buffer': 'gen_buffer',
            'micpanning': 'gen_micpanning',
            'chunkprofile': 'gen_chunkprofile',
            'timeout': 'gen_timeout'
        };

        // Embed-only params (not in URL)
        const embedInputs = {
            'width': 'gen_embed_width',
            'height': 'gen_embed_height',
            'css_class': 'gen_css_class',
            'style': 'gen_css_style'
        };

        function toggleCategory(header) {
            header.parentElement.classList.toggle('open');
        }

        function updateGenerator() {
            let shortcodeParts = [];
            let urlParts = [];
            let selectedCount = 0;

            // Get global defaults
            let globalRoom = document.getElementById('global_room_id')?.value || '';
            let globalPass = document.getElementById('global_password')?.value || '';

            // Text inputs
            for (let param in textInputs) {
                let el = document.getElementById(textInputs[param]);
                if (el && el.value) {
                    shortcodeParts.push(param + '="' + el.value + '"');
                    urlParts.push(param + '=' + encodeURIComponent(el.value));
                    selectedCount++;
                }
            }

            // Add global room/pass to URL preview if not overridden
            if (!document.getElementById('gen_room').value && globalRoom) {
                urlParts.unshift('room=' + encodeURIComponent(globalRoom));
            }
            if (!document.getElementById('gen_password').value && globalPass) {
                urlParts.push('password=' + encodeURIComponent(globalPass));
            }

            // Checkbox options
            checkboxOptions.forEach(opt => {
                let el = document.getElementById('opt_' + opt);
                if (el && el.checked) {
                    shortcodeParts.push(opt + '="true"');
                    urlParts.push(opt);
                    selectedCount++;

                    // Visual feedback
                    el.closest('.nb-vdo-option')?.classList.add('selected');
                } else {
                    document.getElementById('opt_' + opt)?.closest('.nb-vdo-option')?.classList.remove('selected');
                }
            });

            // Embed params
            for (let param in embedInputs) {
                let el = document.getElementById(embedInputs[param]);
                if (el && el.value && el.value !== '100%' && el.value !== '56.25%') {
                    shortcodeParts.push(param + '="' + el.value + '"');
                }
            }

            // Build shortcode
            let shortcode = '[nb_vdoninja';
            if (shortcodeParts.length > 0) {
                shortcode += ' ' + shortcodeParts.join(' ');
            }
            shortcode += ']';

            document.getElementById('gen_output').value = shortcode;

            // Build preview URL
            let previewUrl = 'https://vdo.ninja/?' + urlParts.join('&');
            document.getElementById('gen_preview_link').href = previewUrl;
            document.getElementById('gen_preview_text').textContent = previewUrl;

            // Update summary
            document.getElementById('gen_summary').textContent = selectedCount > 0
                ? selectedCount + ' option' + (selectedCount > 1 ? 's' : '') + ' selected'
                : 'No options selected';
        }

        // Bind events
        document.querySelectorAll('input, select').forEach(el => {
            el.addEventListener('input', updateGenerator);
            el.addEventListener('change', updateGenerator);
        });

        // Presets
        function applyPreset(preset) {
            clearAll();

            switch(preset) {
                case 'obs':
                    check(['clean', 'autostart']);
                    break;
                case 'guest':
                    check(['autostart', 'aec', 'denoise', 'autogain']);
                    break;
                case 'director':
                    check(['director', 'poke', 'approvepopup']);
                    break;
                case 'kiosk':
                    check(['clean', 'autostart', 'nocontrols', 'nocursor']);
                    break;
            }
            updateGenerator();
        }

        function check(opts) {
            opts.forEach(opt => {
                let el = document.getElementById('opt_' + opt);
                if (el) el.checked = true;
            });
        }

        function clearAll() {
            checkboxOptions.forEach(opt => {
                let el = document.getElementById('opt_' + opt);
                if (el) el.checked = false;
            });
            for (let param in textInputs) {
                let el = document.getElementById(textInputs[param]);
                if (el) el.value = '';
            }
            updateGenerator();
        }

        function copyShortcode() {
            let textarea = document.getElementById('gen_output');
            textarea.select();
            navigator.clipboard.writeText(textarea.value);

            let btn = document.querySelector('.nb-vdo-copy-btn');
            btn.textContent = '✓ Copied!';
            setTimeout(() => { btn.textContent = '📋 Copy Shortcode'; }, 2000);
        }

        // Initial update
        updateGenerator();
        </script>
        <?php
    }

    /**
     * Helper to render a checkbox option with tooltip
     */
    private function render_option($id, $label, $tip = '') {
        $tipHtml = $tip ? '<span class="nb-tip" title="' . esc_attr($tip) . '">?</span>' : '';
        return sprintf(
            '<div class="nb-vdo-option">
                <input type="checkbox" id="opt_%s">
                <label for="opt_%s">%s</label>
                %s
            </div>',
            esc_attr($id),
            esc_attr($id),
            esc_html($label),
            $tipHtml
        );
    }
}

new NB_VDONinja();
