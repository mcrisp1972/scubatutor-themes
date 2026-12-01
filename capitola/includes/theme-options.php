<?php

namespace Capitola\ThemeOptions;

use Capitola\Admin_Forms\Settings_Form;
use function Capitola\Helpers\Options\get_color_themes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const GROUP_CONTACT     = 'capitola-contact-info';
const GROUP_BANNERS     = 'capitola-banners';
const GROUP_SOCIALS     = 'capitola-socials';
const GROUP_GOOGLE      = 'capitola-ga';
const GROUP_API_KEYS    = 'capitola-api-keys';
const GROUP_COLOR_THEME = 'capitola-color-theme';

/**
 * Registers the theme options page.
 *
 * @return void
 */
function add_options_page() {
	$colors        = get_color_themes();
	$color_options = array();
	foreach ( $colors as $color ) {
		$color_options[ $color['slug'] ] = $color['name'];
	}

	$form_settings = array(
		'parent_slug' => 'options-general.php',
		'page_title'  => 'Theme Options',
		'menu_title'  => 'Theme Options',
		'menu_slug'   => 'capitola-theme-options',
		'position'    => 82,
		'tabs'        => array(
			'business-info' => array(
				'text'     => 'Business Info',
				'tab_slug' => GROUP_CONTACT,
				'fields'   => array(
					array(
						'type'    => 'sectionstart',
						'heading' => 'Contact Info',
						'desc'    => 'These fields are used for display of your business contact information in the site footer and other contact info areas.',
					),
					array(
						'label'  => 'Business Name',
						'name'   => 'capitola_contact[business_name]',
						'option' => array( 'capitola_contact', 'business_name' ),
						'size'   => 'large',
						'type'   => 'text',
					),
					array(
						'label'  => 'Address',
						'name'   => 'capitola_contact[address]',
						'option' => array( 'capitola_contact', 'address' ),
						'size'   => 'large',
						'type'   => 'textarea',
						'rows'   => 4,
					),
					array(
						'label'  => 'Google Map Link',
						'name'   => 'capitola_contact[gmap_link]',
						'option' => array( 'capitola_contact', 'gmap_link' ),
						'size'   => 'full',
						'type'   => 'text',
					),
					array(
						'label'  => 'Phone',
						'name'   => 'capitola_contact[phone]',
						'option' => array( 'capitola_contact', 'phone' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Email',
						'name'   => 'capitola_contact[email]',
						'option' => array( 'capitola_contact', 'email' ),
						'type'   => 'text',
					),
					array(
						'type'    => 'sectionstart',
						'heading' => 'Hours',
						'desc'    => 'These fields populate store hours sections in the site. You can use any format. Days with empty values will display "Closed."',
					),
					array(
						'label'  => 'Monday',
						'name'   => 'capitola_hours[Monday]',
						'option' => array( 'capitola_hours', 'Monday' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Tuesday',
						'name'   => 'capitola_hours[Tuesday]',
						'option' => array( 'capitola_hours', 'Tuesday' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Wednesday',
						'name'   => 'capitola_hours[Wednesday]',
						'option' => array( 'capitola_hours', 'Wednesday' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Thursday',
						'name'   => 'capitola_hours[Thursday]',
						'option' => array( 'capitola_hours', 'Thursday' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Friday',
						'name'   => 'capitola_hours[Friday]',
						'option' => array( 'capitola_hours', 'Friday' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Saturday',
						'name'   => 'capitola_hours[Saturday]',
						'option' => array( 'capitola_hours', 'Saturday' ),
						'type'   => 'text',
					),
					array(
						'label'  => 'Sunday',
						'name'   => 'capitola_hours[Sunday]',
						'option' => array( 'capitola_hours', 'Sunday' ),
						'type'   => 'text',
					),
				),
			),
			'banners'       => array(
				'text'     => 'Banners',
				'tab_slug' => GROUP_BANNERS,
				'fields'   => array(
					array(
						'type'    => 'sectionstart',
						'heading' => 'Notice Banner',
						'desc'    => 'The notice banner displays at the top of the page, and is used to display important updates or alerts to site visitors. Once an alert is closed by a visitor, they will not see it again for the duration of their visit on the site.',
					),
					array(
						'label'  => 'Show Notice Banner',
						'name'   => 'capitola_notice_banner[display]',
						'option' => array( 'capitola_notice_banner', 'display' ),
						'type'   => 'checkbox',
					),
					array(
						'label'  => 'Notice Banner',
						'name'   => 'capitola_notice_banner[message]',
						'option' => array( 'capitola_notice_banner', 'message' ),
						'type'   => 'wysiwyg',
						'mce_id' => 'banner-message-mce',
						'rows'   => 4,
					),
					array(
						'label'   => 'Banner Color',
						'help'    => 'Signifies important or urgency of the notice. Update is good for store updates like upcoming sales, new store hours, etc.. Alert is a severe notice, like temporary changes in business hours or online sales availability.',
						'name'    => 'capitola_notice_banner[type]',
						'option'  => array( 'capitola_notice_banner', 'type' ),
						'type'    => 'radio',
						'options' => array(
							'update' => 'Update',
							'alert'  => 'Alert',
						),
					),
				),
			),
			'socials'       => array(
				'text'     => 'Socials',
				'tab_slug' => GROUP_SOCIALS,
				'fields'   => array(
					array(
						'type'    => 'sectionstart',
						'heading' => 'Allowed Social Shares',
						'desc'    => 'Select the social networks you would like visitors to be able to share your blogs and other content on.',
					),
					array(
						'label'  => 'Facebook',
						'name'   => 'capitola_social_shares[facebook]',
						'option' => array( 'capitola_social_shares', 'facebook' ),
						'type'   => 'checkbox',
					),
					array(
						'label'  => 'Twitter/X',
						'name'   => 'capitola_social_shares[twitter]',
						'option' => array( 'capitola_social_shares', 'twitter' ),
						'type'   => 'checkbox',
					),
					array(
						'label'  => 'Pinterest',
						'name'   => 'capitola_social_shares[pinterest]',
						'option' => array( 'capitola_social_shares', 'pinterest' ),
						'type'   => 'checkbox',
					),
					array(
						'label'  => 'Bluesky',
						'name'   => 'capitola_social_shares[bluesky]',
						'option' => array( 'capitola_social_shares', 'bluesky' ),
						'type'   => 'checkbox',
					),
					array(
						'label'  => 'LinkedIn',
						'name'   => 'capitola_social_shares[linkedin]',
						'option' => array( 'capitola_social_shares', 'linkedin' ),
						'type'   => 'checkbox',
					),
					array(
						'type'    => 'sectionstart',
						'heading' => 'Social Links',
						'desc'    => 'These are used in the footer and other sectiopns for links to your social network pages.',
					),
					array(
						'label'  => 'Facebook',
						'name'   => 'capitola_social_links[facebook]',
						'option' => array( 'capitola_social_links', 'facebook' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Twitter/X',
						'name'   => 'capitola_social_links[twitter]',
						'option' => array( 'capitola_social_links', 'twitter' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Instagram',
						'name'   => 'capitola_social_links[instagram]',
						'option' => array( 'capitola_social_links', 'instagram' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Youtube',
						'name'   => 'capitola_social_links[youtube]',
						'option' => array( 'capitola_social_links', 'youtube' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Tiktok',
						'name'   => 'capitola_social_links[tiktok]',
						'option' => array( 'capitola_social_links', 'tiktok' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Pinterest',
						'name'   => 'capitola_social_links[pinterest]',
						'option' => array( 'capitola_social_links', 'pinterest' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Bluesky',
						'name'   => 'capitola_social_links[bluesky]',
						'option' => array( 'capitola_social_links', 'bluesky' ),
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Linkedin',
						'name'   => 'capitola_social_links[linkedin]',
						'option' => array( 'capitola_social_links', 'linkedin' ),
						'type'   => 'text',
						'size'   => 'full',
					),
				),
			),
			'api-keys'      => array(
				'text'     => 'API Keys',
				'tab_slug' => GROUP_API_KEYS,
				'fields'   => array(
					array(
						'type'    => 'sectionstart',
						'heading' => 'API Keys',
						'desc'    => 'This key is used to display Google Maps on the site.',
					),
					array(
						'label'  => 'Paid Google Maps API Key',
						'name'   => 'capitola_paid_google_maps_api',
						'option' => 'capitola_paid_google_maps_api',
						'type'   => 'text',
						'size'   => 'full',
					),
					array(
						'label'  => 'Free Google Maps API Key',
						'name'   => 'capitola_free_google_maps_api',
						'option' => 'capitola_free_google_maps_api',
						'type'   => 'text',
						'size'   => 'full',
					),
				),
			),
			'google'        => array(
				'text'     => 'Google Analytics',
				'tab_slug' => GROUP_GOOGLE,
				'fields'   => array(
					array(
						'type'    => 'sectionstart',
						'heading' => 'Google Analytics Scripts',
					),
					array(
						'label'  => 'Head Script',
						'name'   => 'capitola_google[head]',
						'option' => array( 'capitola_google', 'head' ),
						'type'   => 'textarea',
						'rows'   => 4,
						'size'   => 'full',
					),
					array(
						'label'  => 'Body Script',
						'name'   => 'capitola_google[body]',
						'option' => array( 'capitola_google', 'body' ),
						'type'   => 'textarea',
						'rows'   => 4,
						'size'   => 'full',
					),
				),
			),
			'color-themes'  => array(
				'text'     => 'Color Themes',
				'tab_slug' => GROUP_COLOR_THEME,
				'fields'   => array(
					array(
						'type'    => 'sectionstart',
						'heading' => 'Default Color Themes',
						'desc'    => 'These are the default color themes for the site. These can be overridden on individual pages.',
					),
					array(
						'label'   => 'Default Page Color Theme',
						'name'    => 'capitola_default_page_color_theme',
						'option'  => 'capitola_default_page_color_theme',
						'type'    => 'select',
						'options' => $color_options,
					),
				),
			),
		),
	);

	$child_api_fields = apply_filters( 'capitola_child_theme_api_settings', array() );
	if ( ! empty( $child_api_fields ) ) {
		$api_fields                                  = $form_settings['tabs']['api-keys']['fields'];
		$last_field                                  = array_pop( $api_fields );
		$api_fields                                  = array_merge( $api_fields, $child_api_fields );
		$api_fields[]                                = $last_field;
		$form_settings['tabs']['api-keys']['fields'] = $api_fields;
	}

	new Settings_Form(
		$form_settings
	);
}

add_action( 'init', __NAMESPACE__ . '\add_options_page' );

/**
 * Registers theme settings.
 *
 * @return void
 */
function register_theme_settings() {
	register_setting(
		GROUP_CONTACT,
		'capitola_contact',
		array(
			'type'         => 'object',
			'show_in_rest' => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'business_name' => array(
							'type' => 'string',
						),
						'address'       => array(
							'type' => 'string',
						),
						'gmap_link'     => array(
							'type' => 'string',
						),
						'phone'         => array(
							'type' => 'string',
						),
						'email'         => array(
							'type' => 'string',
						),
					),
				),
			),
			'default'      => array(
				'business_name' => '',
				'address'       => '',
				'gmap_link'     => '',
				'phone'         => '',
				'email'         => '',
			),
		)
	);

	register_setting(
		GROUP_CONTACT,
		'capitola_hours',
		array(
			'type'         => 'object',
			'show_in_rest' => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'Monday'    => array(
							'type' => 'string',
						),
						'Tuesday'   => array(
							'type' => 'string',
						),
						'Wednesday' => array(
							'type' => 'string',
						),
						'Thursday'  => array(
							'type' => 'string',
						),
						'Friday'    => array(
							'type' => 'string',
						),
						'Saturday'  => array(
							'type' => 'string',
						),
						'Sunday'    => array(
							'type' => 'string',
						),
					),
				),
			),
			'default'      => array(
				'Monday'    => '',
				'Tuesday'   => '',
				'Wednesday' => '',
				'Thursday'  => '',
				'Friday'    => '',
				'Saturday'  => '',
				'Sunday'    => '',
			),
		)
	);

	register_setting(
		GROUP_BANNERS,
		'capitola_notice_banner',
		array(
			'type'              => 'object',
			'show_in_rest'      => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'display' => array(
							'type' => 'integer',
						),
						'message' => array(
							'type' => 'string',
						),
						'type'    => array(
							'type' => 'string',
						),
					),
				),
			),
			'sanitize_callback' => function ( $value ) {
				if ( ! isset( $value['display'] ) ) {
					$value['display'] = 0;
				}
				return $value;
			},
			'default'           => array(
				'display' => 0,
				'message' => '',
				'type'    => 'update',
			),
		)
	);

	register_setting(
		GROUP_SOCIALS,
		'capitola_social_shares',
		array(
			'type'              => 'object',
			'show_in_rest'      => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'facebook'  => array(
							'type' => 'integer',
						),
						'twitter'   => array(
							'type' => 'integer',
						),
						'pinterest' => array(
							'type' => 'integer',
						),
						'linkedin'  => array(
							'type' => 'integer',
						),
					),
				),
			),
			'default'           => array(
				'facebook'  => 1,
				'twitter'   => 1,
				'pinterest' => 1,
				'linkedin'  => 1,
			),
			'sanitize_callback' => function ( $value ) {
				return array_merge(
					array(
						'facebook'  => 0,
						'twitter'   => 0,
						'pinterest' => 0,
						'linkedin'  => 0,
					),
					$value
				);
			},
		)
	);

	register_setting(
		GROUP_SOCIALS,
		'capitola_social_links',
		array(
			'type'         => 'object',
			'show_in_rest' => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'facebook'  => array(
							'type' => 'string',
						),
						'twitter'   => array(
							'type' => 'string',
						),
						'instagram' => array(
							'type' => 'string',
						),
						'youtube'   => array(
							'type' => 'string',
						),
						'tiktok'    => array(
							'type' => 'string',
						),
						'pinterest' => array(
							'type' => 'string',
						),
						'linkedin'  => array(
							'type' => 'string',
						),
					),
				),
			),
			'default'      => array(
				'facebook'  => '',
				'twitter'   => '',
				'instagram' => '',
				'youtube'   => '',
				'tiktok'    => '',
				'pinterest' => '',
				'linkedin'  => '',
			),
		)
	);

	register_setting(
		GROUP_API_KEYS,
		'capitola_paid_google_maps_api',
		array(
			'type'         => 'string',
			'show_in_rest' => true,
			'default'      => '',
		)
	);

	register_setting(
		GROUP_API_KEYS,
		'capitola_free_google_maps_api',
		array(
			'type'         => 'string',
			'show_in_rest' => true,
			'default'      => '',
		)
	);

	register_setting(
		GROUP_COLOR_THEME,
		'capitola_default_page_color_theme',
		array(
			'type'         => 'string',
			'show_in_rest' => true,
			'default'      => '',
		)
	);

	register_setting(
		GROUP_GOOGLE,
		'capitola_google',
		array(
			'type'    => 'object',
			'default' => array(
				'head' => '',
				'body' => '',
			),
		)
	);
}

add_action( 'init', __NAMESPACE__ . '\register_theme_settings' );
