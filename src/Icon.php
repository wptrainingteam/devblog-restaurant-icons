<?php

declare(strict_types=1);

namespace DevBlog\RestaurantIcons;

/**
 * Enum of icons registered with and used throughout the plugin. Each case
 * represents a single SVG icon shipped with the plugin. The case's backed
 * string value doubles as both the icon's file name (without the `.svg`
 * extension) and the suffix used to build its registration handle. See
 * {@see self::handle()} and {@see self::filePath()}.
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
	 * Collection namespace for all registered icons. Used as the prefix for
	 * each icon's registration handle and as the name under which the icon
	 * collection itself is registered.
	 *
	 * @var string
	 */
	public const COLLECTION = 'devblog-restaurant';

	/**
	 * Absolute path to the icon folder where the SVGs are stored.
	 *
	 * @var string
	 */
	private const ICONS_PATH = PLUGIN_DIR . '/public/icon';

	/**
	 * Returns the icon's translated label. Used as the human-readable name
	 * shown for the icon wherever WordPress displays registered icons
	 * (e.g., the icon picker).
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
	 * Combines {@see self::COLLECTION} with the case's value (e.g.,
	 * `devblog-restaurant/bakery`) to form the handle WordPress uses to
	 * identify the icon when registered via `wp_register_icon()`.
	 */
	public function handle(): string
	{
		return self::COLLECTION . '/' . $this->value;
	}

	/**
	 * Returns the absolute file path to the icon's SVG file. Combines
	 * {@see self::ICONS_PATH} with the case's value to locate the
	 * icon's SVG source file on disk.
	 */
	public function filePath(): string
	{
		return self::ICONS_PATH . '/' . $this->value . '.svg';
	}
}
