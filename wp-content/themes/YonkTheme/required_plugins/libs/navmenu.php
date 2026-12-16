<?php

	if (!defined('ABSPATH')) {
		exit;
	}

	/**
	 * Class Yonk_Nav_Menu
	 *
	 * @since 1.0
	 * @version 1.0
	 * @author Pedro Fernandes
	 * @link https://www.impedro.com
	 */
	class Yonk_Nav_Menu extends Walker_Nav_Menu {
		/**
		 * @see Walker::start_lvl()
		 * @since 3.0.0
		 *
		 * @param string $output Passed by reference. Used to append additional content.
		 * @param int $depth Depth of page. Used for padding.
		 */
		public function start_lvl(&$output, $depth = 0, $args = array()) {
			$indent = str_repeat("\t", $depth);
			$output .= "\n$indent<ul role=\"menu\" class=\" dropdown-menu\">\n";
		}

		/**
		 * @see Walker::start_el()
		 * @since 3.0.0
		 *
		 * @param string $output Passed by reference. Used to append additional content.
		 * @param object $item Menu item data object.
		 * @param int $depth Depth of menu item. Used for padding.
		 * @param int $current_page Menu item ID.
		 * @param object $args
		 */
		public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
			$indent = ($depth) ? str_repeat("\t", $depth) : '';
			/**
			 * Dividers, Headers or Disabled
			 * =============================
			 * Determine whether the item is a Divider, Header, Disabled or regular
			 * menu item. To prevent errors we use the strcasecmp() function to so a
			 * comparison that is not case sensitive. The strcasecmp() function returns
			 * a 0 if the strings are equal.
			 */
			if (strcasecmp($item->attr_title, 'divider') == 0 && $depth === 1) {
				$output .= $indent . '<li role="presentation" class="divider">';
			} else if (strcasecmp($item->title, 'divider') == 0 && $depth === 1) {
				$output .= $indent . '<li role="presentation" class="divider">';
			} else if (strcasecmp($item->attr_title, 'dropdown-header') == 0 && $depth === 1) {
				$output .= $indent . '<li role="presentation" class="dropdown-header">' . esc_attr($item->title);
			} else if (strcasecmp($item->attr_title, 'disabled') == 0) {
				$output .= $indent . '<li role="presentation" class="disabled"><a href="#">' . esc_attr($item->title) . '</a>';
			} else {
				$class_names = $value = '';
				$classes = empty($item->classes) ? array() : (array)$item->classes;
				$classes[] = 'nav-item menu-item-' . $item->ID;
				$class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
				if ($args->has_children)
					$class_names .= ' dropdown';
				if (in_array('current-menu-item', $classes))
					$class_names .= ' active';
				$class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
				$id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
				$id = $id ? ' id="' . esc_attr($id) . '"' : '';
				$output .= $indent . '<li' . $id . $value . $class_names . '>';
				$atts = array();
				$atts['title'] = !empty($item->title) ? $item->title : '';
				$atts['target'] = !empty($item->target) ? $item->target : '';
				$atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
				// If item has_children add atts to a.
				if ($args->has_children) {
					$atts['href'] = '#';
					$atts['data-toggle'] = 'dropdown';
					$atts['class'] = 'nav-link dropdown-toggle';
					$atts['role'] = 'button';
					$atts['data-bs-toggle'] = 'dropdown';
					$atts['aria-expanded'] = 'false';
				} else {
					$atts['href'] = !empty($item->url) ? $item->url : '';
					$atts['class'] = 'nav-link';
				}
				$atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);
				$attributes = '';
				foreach ($atts as $attr => $value) {
					if (!empty($value)) {
						$value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
						$attributes .= ' ' . $attr . '="' . $value . '"';
					}
				}
				$item_output = $args->before;
				/*
				* Menu item icons (Font Awesome)
				* =============================
				* The Title Attribute field holds the icon classes, e.g.
				* "fa-house", "fas fa-house fa-fw" or a legacy value like
				* "glyphicon-home"/"fa fa-home". Legacy Glyphicons and Font
				* Awesome 4 values are normalized to Font Awesome 6 classes.
				*/
				$icon_classes = !empty($item->attr_title) ? self::icon_classes($item->attr_title) : '';
				if ($icon_classes !== '')
					$item_output .= '<a' . $attributes . '><span class="' . esc_attr($icon_classes) . '" aria-hidden="true"></span>&nbsp;';
				else
					$item_output .= '<a' . $attributes . ' data-toggle="tooltip" data-placement="bottom">';
				$item_output .= $args->link_before . esc_html(apply_filters('the_title', $item->title, $item->ID)) . $args->link_after;
				$item_output .= '</a>';
				$item_output .= $args->after;
				$output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
			}
		}

		/**
		 * Normalize legacy menu icon values into Font Awesome 6 classes.
		 *
		 * The menu item "Title Attribute" carries the icon classes. Accepts
		 * current FA values ("fa-house", "fas fa-house fa-fw") and legacy ones
		 * ("home", "glyphicon-home", "fa fa-home"), mapping them to FA 6.
		 *
		 * @param string $value Raw title attribute value.
		 * @return string Space separated FA classes, empty when there is no icon.
		 */
		public static function icon_classes($value) {
			$tokens = preg_split('/\s+/', trim((string) $value), -1, PREG_SPLIT_NO_EMPTY);
			$bases  = array('fa', 'fas', 'far', 'fab', 'fal', 'fad', 'fa-solid', 'fa-regular', 'fa-brands', 'fa-light', 'fa-thin', 'fa-duotone');

			$classes = array();
			$has_base = false;
			$has_fa   = false;

			foreach ($tokens as $token) {
				$token = strtolower($token);

				// Legacy Glyphicons: drop the style class, map "glyphicon-home" to "fa-home".
				if ($token === 'glyphicon') {
					continue;
				}
				if (strpos($token, 'glyphicon-') === 0) {
					$token = 'fa-' . substr($token, strlen('glyphicon-'));
				}

				// Bare icon names ("home") become FA classes ("fa-home").
				// Anything else that is not FA related is kept as a custom class.
				if (strpos($token, 'fa') !== 0 && strpos($token, '-') === false) {
					$token = 'fa-' . $token;
				}

				$token = sanitize_html_class($token);
				if ($token === '') {
					continue;
				}

				if (strpos($token, 'fa') === 0) {
					$has_fa = true;
				}
				if (in_array($token, $bases, true)) {
					$has_base = true;
				}
				if (!in_array($token, $classes, true)) {
					$classes[] = $token;
				}
			}

			if (empty($classes)) {
				return '';
			}

			// FA 6 needs a style class to pick the font; default to solid.
			if ($has_fa && !$has_base) {
				array_unshift($classes, 'fa-solid');
			}

			return implode(' ', $classes);
		}

		/**
		 * Traverse elements to create list from elements.
		 *
		 * Display one element if the element doesn't have any children otherwise,
		 * display the element and its children. Will only traverse up to the max
		 * depth and no ignore elements under that depth.
		 *
		 * This method shouldn't be called directly, use the walk() method instead.
		 *
		 * @see Walker::start_el()
		 * @since 2.5.0
		 *
		 * @param object $element Data object
		 * @param array $children_elements List of elements to continue traversing.
		 * @param int $max_depth Max depth to traverse.
		 * @param int $depth Depth of current element.
		 * @param array $args
		 * @param string $output Passed by reference. Used to append additional content.
		 * @return null Null on failure with no changes to parameters.
		 */
		public function display_element($element, &$children_elements, $max_depth, $depth, $args, &$output) {
			if (!$element)
				return;
			$id_field = $this->db_fields['id'];
			// Display this element.
			if (is_object($args[0]))
				$args[0]->has_children = !empty($children_elements[$element->$id_field]);
			parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
		}

		/**
		 * Menu Fallback
		 * =============
		 * If this function is assigned to the wp_nav_menu's fallback_cb variable
		 * and a manu has not been assigned to the theme location in the WordPress
		 * menu manager the function with display nothing to a non-logged in user,
		 * and will add a link to the WordPress menu manager if logged in as an admin.
		 *
		 * @param array $args passed from the wp_nav_menu function.
		 *
		 */
		public static function fallback($args) {
			if (current_user_can('manage_options')) {
				$args = (object) $args;
				$container      = isset($args->container) ? $args->container : '';
				$container_id   = isset($args->container_id) ? $args->container_id : '';
				$container_class = isset($args->container_class) ? $args->container_class : '';
				$menu_id        = isset($args->menu_id) ? $args->menu_id : '';
				$menu_class     = isset($args->menu_class) ? $args->menu_class : '';

				$fb_output = null;
				if ($container) {
					$fb_output = '<' . tag_escape($container);
					if ($container_id)
						$fb_output .= ' id="' . esc_attr($container_id) . '"';
					if ($container_class)
						$fb_output .= ' class="' . esc_attr($container_class) . '"';
					$fb_output .= '>';
				}
				$fb_output .= '<ul';
				if ($menu_id)
					$fb_output .= ' id="' . esc_attr($menu_id) . '"';
				if ($menu_class)
					$fb_output .= ' class="' . esc_attr($menu_class) . '"';
				$fb_output .= '>';
				$fb_output .= '<li class="nav-item"><a class="nav-link" href="' . esc_url(admin_url('nav-menus.php')) . '">' . esc_html__('Add a menu', 'yonktheme') . '</a></li>';
				$fb_output .= '</ul>';
				if ($container)
					$fb_output .= '</' . tag_escape($container) . '>';
				echo $fb_output;
			}
		}
	}