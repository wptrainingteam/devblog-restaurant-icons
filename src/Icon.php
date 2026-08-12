<?php

/**
 * Icon enum.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPL-3.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-a-boy-in-the-wild
 */

declare(strict_types=1);

namespace DevBlog\RestaurantIcons;

/**
 * Enum of icons registered with and used throughout the plugin.
 */
enum Icon: string
{
	case Bakery      = 'bakery';
	case Bento       = 'bento';
	case Breakfast   = 'breakfast';
	case Brunch      = 'brunch';
	case Cake        = 'cake';
	case Dinner      = 'dinner';
	case Kebab       = 'kebab';
	case Lunch       = 'lunch';
	case Ramen       = 'ramen';
	case Restaurant  = 'restaurant';
	case RiceBowl    = 'rice-bowl';
	case SoupKitchen = 'soup-kitchen';
	case Tapas       = 'tapas';

	/**
	 * Collection namespace for all registered icons.
	 */
	public const COLLECTION = 'devblog-restaurant';

	/**
	 * Path to the icons folder relative to the theme root.
	 */
	private const ICONS_PATH = PLUGIN_DIR . '/public/icon';

	/**
	 * Returns the icon's translated label.
	 */
	public function label(): string
	{
		return match ($this) {
			self::Bakery      => __('Bakery', 'devblog-restaurant-icons'),
			self::Bento       => __('Bento', 'devblog-restaurant-icons'),
			self::Breakfast   => __('Breakfast', 'devblog-restaurant-icons'),
			self::Brunch      => __('Brunch', 'devblog-restaurant-icons'),
			self::Cake        => __('Cake', 'devblog-restaurant-icons'),
			self::Dinner      => __('Dinner', 'devblog-restaurant-icons'),
			self::Kebab       => __('Kebab', 'devblog-restaurant-icons'),
			self::Lunch       => __('Lunch', 'devblog-restaurant-icons'),
			self::Ramen       => __('Ramen', 'devblog-restaurant-icons'),
			self::Restaurant  => __('Restaurant', 'devblog-restaurant-icons'),
			self::RiceBowl    => __('Rice Bowl', 'devblog-restaurant-icons'),
			self::SoupKitchen => __('Soup Kitchen', 'devblog-restaurant-icons'),
			self::Tapas       => __('Tapas', 'devblog-restaurant-icons')
		};
	}

	/**
	 * Returns the icon's full name with the namespace for registration.
	 */
	public function handle(): string
	{
		return self::COLLECTION . '/' . $this->value;
	}

	/**
	 * Returns the absolute file path to the icon's SVG file.
	 */
	public function filePath(): string
	{
		return self::ICONS_PATH . '/' . $this->value . '.svg';
	}
}
