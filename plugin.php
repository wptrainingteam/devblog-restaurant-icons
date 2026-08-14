<?php

/**
 * Plugin Name:       DevBlog: Restaurant Icons
 * Plugin URI:        https://github.com/wptrainingteam/devblog-restaurant-icons
 * Description:       WordPress 7.1+ demo plugin for registering icon collections.
 * Version:           1.0.0
 * Requires at least: 7.1
 * Requires PHP:      8.1
 * Author:            Developer Blog
 * Author URI:        https://developer.wordpress.org/news
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       devblog-restaurant-icons
 */

declare(strict_types=1);

namespace DevBlog\RestaurantIcons;

# Prevent direct access.
defined('ABSPATH') || exit;

# Define the plugin constants.
const PLUGIN_DIR = __DIR__;

# Load classes manually. In production, use an autoloader.
require_once PLUGIN_DIR . '/src/Icon.php';
require_once PLUGIN_DIR . '/src/IconRegistrar.php';

# Bootstrap services.
add_action('plugins_loaded', static function (): void {
	(new IconRegistrar())->boot();
});
