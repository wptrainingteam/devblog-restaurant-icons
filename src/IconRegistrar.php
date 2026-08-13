<?php

declare(strict_types=1);

namespace DevBlog\RestaurantIcons;

/**
 * Wires the plugin's {@see Icon} cases into WordPress's icon registry by
 * hooking {@see self::register()} onto the `init` action.
 */
final class IconRegistrar
{
	/**
	 * Entry point for the class. Call once during plugin bootstrap to hook
	 * icon registration into WordPress's `init` action.
	 */
	public function boot(): void
	{
		add_action('init', $this->register(...));
	}

	/**
	 * Registers the icon collection via `wp_register_icon_collection()`,
	 * then registers every case of {@see Icon} within it via
	 * `wp_register_icon()`, using each icon's handle, label, and file path.
	 */
	private function register(): void
	{
		// Register the collection.
		wp_register_icon_collection(Icon::COLLECTION, [
			'label'       => __('Restaurant', 'devblog-restaurant-icons'),
			'description' => __('Demo icons provided by the DevBlog Restaurant Icons plugin.', 'devblog-restaurant-icons')
		]);

		// Register icons for the collection.
		foreach (Icon::cases() as $icon) {
			wp_register_icon($icon->handle(), [
				'label'     => $icon->label(),
				'file_path' => $icon->filePath()
			]);
		}
	}
}
