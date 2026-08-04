<?php

return array (
  'title' => 'Users',
  'singular' => 'User',
  'plural' => 'Users',
  'create' => 'Create user',
  'edit' => 'Edit user',
  'fields' => 
  array (
    'id' => 'ID',
    'name' => 'Full name',
    'display_name' => 'Display name',
    'username' => 'Username',
    'email' => 'Email address',
    'email_verified_at' => 'Email verified at',
    'password' => 'Password',
    'password_hint' => 'Leave blank to keep the current password.',
    'status' => 'Account status',
    'locale' => 'Language',
    'timezone' => 'Timezone',
    'appearance_mode' => 'Appearance',
    'primary_group' => 'Primary user group',
    'secondary_groups' => 'Secondary user groups',
    'is_admin' => 'Emergency administrator access',
    'last_login_at' => 'Last login',
    'created_at' => 'Registration date',
    'avatar' => 'Avatar',
  ),
  'status' => 
  array (
    'active' => 'Active',
    'disabled' => 'Disabled',
    'pending' => 'Pending verification',
  ),
  'actions' => 
  array (
    'verify_email' => 'Mark email as verified',
    'disable' => 'Disable account',
    'activate' => 'Activate account',
  ),
  'messages' => 
  array (
    'cannot_delete_self' => 'You cannot delete your own administrator account.',
  ),
  'errors' => [
    'invalid_status' => 'The selected account status is invalid.',
    'invalid_timezone' => 'The selected timezone is invalid.',
    'guest_primary_group' => 'The guest group cannot be assigned as a registered user’s primary group.',
  ],
);
