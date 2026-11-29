<?php
/***
 * 系统模块语言包（English）
 * 键名与 zh-cn.php 保持一致
*/
return array
(
	'common' => array
	(
		'yes' => 'OK',
		'no' => 'Cancel',
		'empty' => 'No records.',
		'select' => 'Please select a record.',
		'action' => 'Please select an action.',
		'invalid' => 'Invalid parameter [ {arg} ].',
		'delete_confirm' => 'Delete [ #{ids} ]?',
		'no_rights' => 'You do not have permission to perform this operation.',
		'save' => 'Save changes',
		'discard' => 'Discard changes',
		'discard_confirm' => 'Discard the changes and close this window?'
	),
	'shell' => array
	(
		'title' => 'Control Panel',
		'start' => 'Start',
		'show_desktop' => 'Show desktop',
		'visit_site' => 'View site',
		'skin' => 'Theme',
		'logout' => 'Sign out',
		'logout_confirm' => 'Sign out now?',
		'edit_user' => 'Edit user',
		'guest' => 'Guest'
	),
	'settings' => array
	(
		'title' => 'Settings',
		'site_name' => 'Site name',
		'site_domain' => 'Site domain',
		'site_language' => 'Interface language',
		'site_language_tip' => 'Default interface language. Users can choose a different one in their profile.',
		'domainlock' => 'Domain lock',
		'domainlock_tip' => 'Redirect other domains to this one',
		'rewrite' => 'Path rewrite',
		'rewrite_tip' => 'Enable URL rewriting (pretty URLs)',
		'page_title' => 'Page title',
		'keywords' => 'Page keywords',
		'description' => 'Page description',
		'counter' => 'Analytics code',
		'copyright' => 'Copyright',
		'pagesize' => 'Page size',
		'pagesize_tip' => 'Number of items per page on the front-end lists',
		'email' => 'Sender address',
		'email_tip' => 'From address used for system emails',
		'emailserver' => 'Mail server',
		'emailserver_tip' => 'SMTP server used by the sender address',
		'emailpassword' => 'Mail password',
		'emailpassword_tip' => 'Password for the sender mailbox'
	),
	'cache' => array
	(
		'title' => 'Cache',
		'select_dir' => 'Please select a directory.',
		'clean_confirm' => 'Clear the selected directories?',
		'select' => 'Select',
		'clean' => 'Clear',
		'empty' => 'No cache found.',
		'select_all' => 'Select all',
		'clean_selected' => 'Clear selected',
		'cachetime' => 'Front-end cache lifetime (seconds)',
		'save' => 'Save'
	),
	'modules' => array
	(
		'title' => 'Modules',
		'set_default' => 'Set as default',
		'update' => 'Update',
		'disable' => 'Disable',
		'enable' => 'Enable',
		'default_tag' => ' [default]',
		'author' => 'Author: ',
		'official' => 'Official: ',
		'updated' => 'Updated: '
	),
	'files' => array
	(
		'title' => 'Attachments',
		'batch' => 'Bulk actions',
		'delete' => 'Delete',
		'apply' => 'Apply',
		'all_types' => 'All types',
		'image' => 'Images',
		'video' => 'Video',
		'audio' => 'Audio',
		'document' => 'Documents',
		'archive' => 'Archives',
		'filter' => 'Filter',
		'reset' => 'Reset',
		'col_file' => 'File',
		'col_size' => 'Size',
		'col_url' => 'Link',
		'col_hits' => 'Downloads',
		'col_date' => 'Date',
		'remote' => 'Remote file',
		'view' => 'View',
		'upload_new' => 'Upload file',
		'local' => 'Local',
		'server' => 'Uploaded',
		'network' => 'Remote',
		'local_title' => 'Files on this computer',
		'server_title' => 'Files already on the server',
		'network_title' => 'Remote files',
		'search' => 'Search',
		'all_files' => 'All files',
		'image_count' => 'Images ({count})',
		'uploading' => 'Uploading...',
		'upload_done' => 'Finished: {ok} succeeded, {fail} failed.&nbsp;&nbsp;Click to continue uploading',
		'upload_fail' => 'Upload failed: {name}',
		'size_exceed' => 'File exceeds the size limit: {name}',
		'max_files' => 'Up to 20 files can be uploaded at a time',
		'size_limit' => 'Maximum file size: {size}MB.',
		'allow_types' => 'Allowed file types: {types}',
		'url' => 'URL',
		'file_title' => 'Title',
		'name' => 'Name',
		'align' => 'Alignment',
		'align_none' => 'None',
		'align_left' => 'Left',
		'align_center' => 'Center',
		'align_right' => 'Right'
	),
	'skins' => array
	(
		'title' => 'Console theme',
		'apply' => 'Click to apply this theme',
		'author' => 'Author: ',
		'updated' => 'Updated: ',
		'mail' => 'Email: ',
		'official' => 'Support: '
	),
	'error' => array
	(
		'title' => 'Error',
		'refresh' => 'Refresh'
	),
	'notfound' => array
	(
		'title' => 'Page not found',
		'back' => 'Back to home'
	),
	'js' => array
	(
		'refresh' => 'Refresh',
		'min' => 'Minimize',
		'max' => 'Maximize',
		'close' => 'Close',
		'ok' => 'OK',
		'cancel' => 'Cancel',
		'tip' => 'Notice',
		'error' => 'Error',
		'loading' => 'Processing...',
		'success' => 'Done.',
		'bad_response' => 'Invalid server response.',
		'use' => 'Use',
		'add_file' => 'Add file',
		'insert_attachment' => 'Insert attachment',
		'html_source' => 'HTML source',
		'bold' => 'Bold',
		'italic' => 'Italic',
		'underline' => 'Underline',
		'strike' => 'Strikethrough',
		'list' => 'List',
		'indent' => 'Indent',
		'blockquote' => 'Quote',
		'code_block' => 'Code block',
		'link' => 'Link',
		'image' => 'Insert image',
		'clean' => 'Clear formatting',
		'header' => 'Heading',
		'align' => 'Alignment',
		'color' => 'Text color',
		'background' => 'Background color'
	),
	'err' => array
	(
		'menu_rights' => 'Undeclared menu permissions: {list}.',
		'core_disable' => 'Core modules cannot be disabled.',
		'default_disable' => 'The default module cannot be disabled. Set another module as default first.',
		'module_missing' => 'Module [ {name} ] is not installed.',
		'skin_failed' => 'Failed to apply the theme.',
		'bad_param' => 'Invalid parameter.',
		'bad_param_arg' => 'Invalid parameter [ {arg} ].',
		'empty_filename' => 'Please enter a file name.',
		'delete_failed' => 'Failed to delete the attachment.',
		'invalid_request' => 'Invalid request.',
		'csrf' => 'Session verification failed. Please refresh the page and try again.',
		'db_title' => 'Database Connection Failed',
		'db_fail' => 'Failed to connect to the database. Please check the connection settings in store/config/system.database.php.'
	),
	'logs' => array
	(
		'title' => 'Logs',
		'user' => 'User',
		'filter' => 'Filter',
		'reset' => 'Reset',
		'event' => 'Event',
		'ip' => 'IP',
		'time' => 'Time',
		'delete' => 'Delete',
		'empty' => 'No records.',
		'batch' => 'Bulk actions',
		'apply' => 'Apply',
		'clear_all' => 'Clear all',
		'confirm_select' => 'Please select a record.',
		'confirm_delete' => 'Delete [ #{ids} ]?',
		'confirm_action' => 'Please select an action.'
	),
	'page' => array
	(
		'size' => '{size} per page',
		'total' => 'Total {total}',
		'first' => 'First',
		'prev' => 'Previous',
		'next' => 'Next',
		'last' => 'Last',
		'number' => 'Page {page}'
	),
	'upload' => array
	(
		'no_file' => 'No file selected.',
		'bad_path' => 'Invalid save path: {path}',
		'bad_suffix' => 'Invalid file type.',
		'size_limit' => 'File exceeds the size limit. Maximum {size}M.',
		'err_ini' => 'File exceeds the server limit (upload_max_filesize). Please contact the administrator.',
		'err_form' => 'File exceeds the form limit (MAX_FILE_SIZE).',
		'err_partial' => 'The file was only partially uploaded.',
		'err_nofile' => 'No file was uploaded.',
		'err_tmp' => 'Missing temporary folder.',
		'err_write' => 'Failed to write the file. Please check directory permissions.',
		'err_ext' => 'Upload blocked by a PHP extension.',
		'err_code' => 'Upload failed. Error code: {code}',
		'mkdir' => 'Failed to create the upload directory. Please check permissions on the store directory.',
		'move' => 'Failed to upload the file. Please check permissions.'
	),
	'date' => array
	(
		'today' => 'Today {time}',
		'yesterday' => 'Yesterday {time}',
		'before_yesterday' => '2 days ago {time}'
	),
	//Module metadata overrides: module name, description, menus, permission names
	'meta' => array
	(
		'basic' => array
		(
			'name' => 'System',
			'desc' => 'System core providing the base runtime, module control, global settings and category management.'
		),
		'menus' => array
		(
			'fc.settings' => 'Settings',
			'fc.modules' => 'Modules',
			'fc.cache' => 'Cache',
			'fc.files' => 'Attachments',
			'fc.logs' => 'Logs'
		),
		'rights' => array
		(
			'system.login' => 'Console sign-in',
			'system.site.select' => 'View settings',
			'system.site.update' => 'Update settings',
			'system.modules.select' => 'View modules',
			'system.modules.insert' => 'Install modules',
			'system.modules.update' => 'Update modules',
			'system.modules.disable' => 'Disable modules',
			'system.modules.order' => 'Order modules',
			'system.modules.delete' => 'Uninstall modules',
			'system.logs.select' => 'View logs',
			'system.logs.delete' => 'Clear logs',
			'system.logs.ip' => 'View log IPs',
			'system.file.select' => 'View attachments',
			'system.file.update' => 'Update attachments',
			'system.file.delete' => 'Delete attachments',
			'system.file.upload' => 'Upload files',
			'system.cache' => 'Manage cache'
		)
	)
);
?>
