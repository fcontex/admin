<?php
/***
 * 用户模块语言包（English）
 * 键名与 zh-cn.php 保持一致
*/
return array
(
	'login' => array
	(
		'title' => 'Sign in',
		'brand' => '{name} Sign in',
		'account' => 'Account',
		'password' => 'Password',
		'submit' => 'Sign in',
		'forgot' => 'Forgot password?',
		'back_home' => 'Back to home',
		'help' => 'Get help and developer resources for {name}:',
		'resources' => 'Find online resources',
		'account_required' => 'Please enter your account.',
		'password_required' => 'Please enter your password.',
		'checking' => 'Verified. Loading the console...',
		'unknown_error' => 'Unexpected error. Please try again.'
	),
	'fetchcode' => array
	(
		'title' => 'Reset password',
		'account' => 'Account',
		'email' => 'Email address',
		'submit' => 'OK',
		'cancel' => 'Cancel',
		'no_email' => 'Forgot the email address? Please contact the administrator.'
	),
	'resetcode' => array
	(
		'title' => 'Reset password',
		'username' => 'Username',
		'username_tip' => 'Enter your username to verify it matches the email address',
		'new_password' => 'New password',
		'confirm_password' => 'Confirm password',
		'submit' => 'Confirm',
		'home' => 'Console home'
	),
	'common' => array
	(
		'empty' => 'No records.',
		'select' => 'Please select a record.',
		'action' => 'Please select an action.',
		'invalid' => 'Invalid parameter [ {arg} ].',
		'delete_confirm' => 'Delete [ #{ids} ]?',
		'delete' => 'Delete',
		'edit' => 'Edit',
		'batch' => 'Bulk actions',
		'apply' => 'Apply',
		'filter' => 'Filter',
		'reset' => 'Reset',
		'select_all' => 'Select all',
		'required' => 'Required',
		'submit_insert' => 'Add',
		'submit_update' => 'Save changes',
		'cancel_insert' => 'Discard',
		'cancel_update' => 'Discard changes',
		'discard_confirm' => 'Discard the changes and close this window?'
	),
	'group' => array
	(
		'select_title' => 'Groups',
		'insert_title' => 'Add group',
		'update_title' => 'Edit group',
		'name' => 'Group name',
		'desc' => 'Group description',
		'rights' => 'Group permissions',
		'col_group' => 'Group',
		'col_desc' => 'Description'
	),
	'user' => array
	(
		'select_title' => 'Users',
		'insert_title' => 'Add user',
		'update_title' => 'Edit user',
		'group' => 'Group',
		'group_placeholder' => '=Select a group=',
		'face' => 'Avatar',
		'set_face' => 'Set avatar',
		'clear' => 'Clear',
		'username' => 'Account',
		'password' => 'Password',
		'password2' => 'Confirm password',
		'password_tip' => 'Leave blank to keep the current password',
		'name' => 'Full name',
		'lang' => 'Interface language',
		'lang_follow' => 'Follow system',
		'email' => 'Email address',
		'phone' => 'Phone number',
		'address' => 'Address',
		'desc' => 'Description',
		'filter_username' => 'Account',
		'filter_name' => 'Full name',
		'col_username' => 'Account',
		'col_group' => 'Group',
		'col_name' => 'Full name',
		'col_email' => 'Email',
		'col_phone' => 'Phone'
	),
	'err' => array
	(
		'group_name' => 'Please enter the group name.',
		'bad_param' => 'Invalid parameter [ {arg} ].',
		'unselected' => 'No item selected.',
		'select_group' => 'Please select a group.',
		'account' => 'Please enter an account.',
		'password' => 'Please enter a password.',
		'password_mismatch' => 'The two passwords do not match.',
		'name' => 'Please enter the full name.',
		'edit_denied' => 'You do not have permission to edit this user.',
		'username' => 'Please enter the account.',
		'passwd' => 'Please enter the password.',
		'locked' => 'Too many attempts. Please try again in {wait} minute(s).',
		'login_failed' => 'Incorrect account or password. {left} attempt(s) left.',
		'no_console' => 'You do not have permission to sign in to the console.',
		'account_fill' => 'Please enter the account.',
		'email_invalid' => 'Please enter a valid email address.',
		'account_email' => 'The account and email address do not match.',
		'param' => 'Invalid parameter.',
		'username_wrong' => 'Incorrect account.',
		'user_not_found' => 'Failed to load the user.',
		'link_expired' => 'The link has expired.',
		'new_password' => 'Please enter a new password.',
		'invalid_request' => 'Invalid request.',
		'reset_user_missing' => 'Error: user not found. The link may already have been used.',
		'reset_link_expired' => 'Error: the link has expired. Request a new password reset link.'
	),
	'mail' => array
	(
		'sender' => 'Fcontex Mailer',
		'subject' => 'Fcontex password reset',
		'intro' => 'Hello, this is a password reset email from <a href="http://www.fcontex.com" target="_blank">Fcontex</a>.<br /><br />',
		'link' => 'Click the link below to set a new password: <a href="{url}" target="_blank">{url}</a>',
		'expire' => '<br />The link is valid for 15 minutes. Please change your password as soon as possible.'
	),
	//Module metadata overrides
	'meta' => array
	(
		'basic' => array
		(
			'name' => 'Users',
			'desc' => 'User module providing user management and permission control.'
		),
		'menus' => array
		(
			'fc.group.select' => 'Groups',
			'fc.group.insert' => 'Add group',
			'fc.user.select' => 'Users',
			'fc.user.insert' => 'Add user'
		),
		'rights' => array
		(
			'user.group.select' => 'View groups',
			'user.group.insert' => 'Add groups',
			'user.group.update' => 'Edit groups',
			'user.group.delete' => 'Delete groups',
			'user.select' => 'View users',
			'user.insert' => 'Add users',
			'user.update' => 'Edit users',
			'user.delete' => 'Delete users'
		)
	)
);
?>
