<?php

return array (
  'title' => 'Appearance',
  'defaults' => 
  array (
    'site_description' => 'A multilingual platform for practical digital tools and technical services.',
    'footer_description' => 'Smart technical tools in one organized and secure platform.',
    'copyright' => '© :year IT360AI. All rights reserved.',
  ),
  'branding' => 
  array (
    'title' => 'Brand identity',
    'description' => 'Control the site name, logos, colors, and global visual dimensions.',
    'site_name' => 'Site name',
    'site_description_ar' => 'Site description in Arabic',
    'site_description_en' => 'Site description in English',
    'logo_light' => 'Logo for light appearance',
    'logo_dark' => 'Logo for dark appearance',
    'favicon' => 'Browser icon',
    'primary_color' => 'Primary color',
    'accent_color' => 'Accent color',
    'default_appearance' => 'Default appearance',
    'container_width' => 'Maximum container width',
    'border_radius' => 'Interface corner radius',
  ),
  'header' => 
  array (
    'title' => 'Header',
    'description' => 'Control the public header and the actions displayed inside it.',
    'enabled' => 'Enable header',
    'sticky' => 'Keep header visible while scrolling',
    'show_logo' => 'Show logo',
    'show_nav' => 'Show primary navigation',
    'show_account' => 'Show account actions',
    'show_language_switcher' => 'Show language switcher',
    'show_appearance_switcher' => 'Show appearance switcher',
  ),
  'footer' => 
  array (
    'title' => 'Footer',
    'description' => 'Manage the footer content and its interface controls.',
    'enabled' => 'Enable footer',
    'description_ar' => 'Footer description in Arabic',
    'description_en' => 'Footer description in English',
    'copyright_ar' => 'Copyright text in Arabic',
    'copyright_en' => 'Copyright text in English',
    'show_language' => 'Show language switcher',
    'show_appearance' => 'Show appearance switcher',
  ),
  'social' => 
  array (
    'title' => 'Social links',
    'x' => 'X / Twitter URL',
    'github' => 'GitHub URL',
    'linkedin' => 'LinkedIn URL',
  ),
  'modes' => 
  array (
    'light' => 'Light',
    'dark' => 'Dark',
    'system' => 'System',
  ),
  'switcher' => 
  array (
    'label' => 'Appearance',
    'light' => 'Use light appearance',
    'dark' => 'Use dark appearance',
    'system' => 'Use system appearance',
  ),
  'navigation' => 
  array (
    'singular' => 'Navigation item',
    'plural' => 'Public navigation',
    'title_ar' => 'Arabic title',
    'title_en' => 'English title',
    'location' => 'Display location',
    'locations' => 
    array (
      'header' => 'Header',
      'footer' => 'Footer',
      'both' => 'Header and footer',
    ),
    'url_type' => 'Destination type',
    'url_types' => 
    array (
      'route' => 'Named application route',
      'internal_path' => 'Internal path',
      'external_url' => 'External URL',
      'page' => 'Managed page',
    ),
    'route_name' => 'Route name',
    'url_value' => 'Destination value',
    'page_key' => 'Managed page',
    'icon' => 'Icon name',
    'parent' => 'Parent item',
    'sort_order' => 'Sort order',
    'is_enabled' => 'Enabled',
    'show_for_guests' => 'Visible to guests',
    'show_for_users' => 'Visible to signed-in users',
    'open_in_new_tab' => 'Open in a new tab',
    'required_permission' => 'Required permission',
    'errors' => 
    array (
      'unsafe_destination' => 'The selected destination is not safe or valid.',
      'invalid_permission' => 'The selected required permission does not exist.',
      'parent_cycle' => 'A navigation item cannot be nested inside itself or one of its descendants.',
    ),
    'url_hints' => 
    array (
      'route' => 'Enter an existing Laravel route name.',
      'internal_path' => 'Enter a path beginning with /.',
      'external_url' => 'Enter a complete HTTPS URL.',
      'page' => 'Enter the internal key of a published managed page.',
    ),
  ),
  'homepage' => 
  array (
    'singular' => 'Homepage section',
    'plural' => 'Homepage sections',
    'title' => 'Homepage section',
    'key' => 'Internal key',
    'type' => 'Section type',
    'types' => 
    array (
      'hero' => 'Hero',
      'content' => 'Content',
      'tools' => 'Tools placeholder',
      'cta' => 'Call to action',
    ),
    'title_ar' => 'Arabic title',
    'title_en' => 'English title',
    'description_ar' => 'Arabic description',
    'description_en' => 'English description',
    'action_label_ar' => 'Arabic action label',
    'action_label_en' => 'English action label',
    'action_url' => 'Safe internal action destination',
    'sort_order' => 'Sort order',
    'is_enabled' => 'Enabled',
    'action_url_hint' => 'Use a safe internal path beginning with / or a page anchor beginning with #.',
    'errors' => 
    array (
      'invalid_type' => 'The selected homepage section type is invalid.',
      'invalid_action_url' => 'The action destination must be a safe internal path or page anchor.',
    ),
  ),
  'saved' => 'Appearance settings were saved.',
  'errors' => 
  array (
    'invalid_social_network' => 'The selected social network is not supported.',
    'invalid_color' => 'Enter a valid six-digit hexadecimal color.',
    'invalid_mode' => 'The selected appearance mode is invalid.',
    'invalid_container_width' => 'Container width must be between 960 and 1920 pixels.',
    'invalid_radius' => 'Corner radius must be between 0 and 32 pixels.',
    'invalid_social_url' => 'Social links must use a valid HTTP or HTTPS URL.',
  ),
);
