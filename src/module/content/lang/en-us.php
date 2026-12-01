<?php
/***
 * 内容模块语言包（English）
 * 键名与 zh-cn.php 保持一致
*/
return array
(
	'common' => array
	(
		'empty' => 'No records.',
		'select' => 'Please select a record.',
		'action' => 'Please select an action.',
		'invalid' => 'Invalid parameter [ {arg} ].',
		'delete_confirm' => 'Delete [ #{ids} ]?',
		'delete' => 'Delete',
		'edit' => 'Edit',
		'refresh' => 'Refresh',
		'batch' => 'Bulk actions',
		'apply' => 'Apply',
		'filter' => 'Filter',
		'reset' => 'Reset',
		'required' => 'Required',
		'submit_insert' => 'Add',
		'submit_update' => 'Save changes',
		'cancel_insert' => 'Discard',
		'cancel_update' => 'Discard changes',
		'discard_confirm' => 'Discard the changes and close this window?'
	),
	'content' => array
	(
		'select_title' => 'Contents',
		'insert_title' => 'Add content',
		'update_title' => 'Edit content',
		'col_title' => 'Title',
		'col_category' => 'Category',
		'col_status' => 'Status',
		'col_updated' => 'Last updated',
		'main_title' => 'Main title',
		'subtitle' => 'Subtitle',
		'download' => 'Download URL',
		'category' => 'Category',
		'category_placeholder' => '=Select a category=',
		'cover' => 'Cover',
		'set_cover' => 'Set cover',
		'clear' => 'Clear',
		'pictures' => 'Gallery',
		'add_picture' => 'Add image',
		'tags' => 'Tags',
		'tags_tip' => 'Separate tags with commas',
		'no_tags' => 'No tags',
		'close' => 'Close',
		'summary' => 'Summary',
		'summary_auto' => 'Generate the summary from the content automatically',
		'body' => 'Content',
		'publish_time' => 'Publish time',
		'publish_time_tip' => 'Required. Items are sorted by this time in descending order.',
		'attributes' => 'Extra options',
		'draft' => 'Draft',
		'fixed' => 'Pinned',
		'unfixed' => 'Unpin',
		'allow_comment' => 'Allow comments',
		'custom_seo' => 'Custom SEO options',
		'custom_page_seo' => 'Custom page SEO options',
		'seo_title' => 'Page title',
		'seo_keywords' => 'Page keywords',
		'seo_description' => 'Page description',
		'all_categories' => 'All categories',
		'all_status' => 'All statuses',
		'uncategorized' => 'None',
		'published' => 'Published'
	),
	'category' => array
	(
		'select_title' => 'Categories',
		'insert_title' => 'Add category',
		'update_title' => 'Edit category',
		'name' => 'Category name',
		'type' => 'Category type',
		'type_normal' => 'Standard category',
		'type_link' => 'Link',
		'url' => 'Link URL',
		'target' => 'Open in',
		'target_self' => 'Same window',
		'target_blank' => 'New window',
		'parent' => 'Parent category',
		'parent_none' => '=No parent=',
		'desc' => 'Description',
		'expand' => 'Expand',
		'show' => 'Show',
		'has_children_tip' => 'Categories with sub-categories cannot change this setting.',
		'empty' => 'No categories yet.',
		'add_now' => 'Add one now',
		'type_tag_category' => 'Category',
		'type_tag_link' => 'Link'
	),
	'page' => array
	(
		'select_title' => 'Pages',
		'insert_title' => 'Add page',
		'update_title' => 'Edit page',
		'title' => 'Title',
		'uncategorized' => 'Uncategorized'
	),
	'tags' => array
	(
		'select_title' => 'Tags',
		'save' => 'Save changes',
		'delete_selected' => 'Delete selected'
	),
	'navigate' => array
	(
		'select_title' => 'Navigation',
		'order' => 'Order: ',
		'title' => 'Title: ',
		'url' => 'URL: ',
		'target_new' => 'New window',
		'enable' => 'Enabled',
		'delete' => 'Delete',
		'empty' => 'No navigation items yet.',
		'save' => 'Save changes',
		'add' => 'Add item',
		'add_new' => 'Add navigation',
		'type' => 'Type: ',
		'type_custom' => 'Custom',
		'type_category' => 'Category',
		'type_page' => 'Page',
		'category' => 'Category: ',
		'page' => 'Page: ',
		'confirm' => 'OK',
		'discard' => 'Discard',
		'delete_confirm' => 'Delete this navigation item?',
		'url_tip' => 'e.g. http://www.fcontex.com'
	),
	'settings' => array
	(
		'site_info' => 'Site information',
		'html_title' => 'Page title',
		'html_keywords' => 'Page keywords',
		'html_description' => 'Page description',
		'html_counter' => 'Analytics code',
		'copyright' => 'Copyright',
		'page_size' => 'List page size',
		'page_size_tip' => 'Items per page on front-end list, search and tag pages'
	),
	'theme' => array
	(
		'settings_title' => 'Settings',
		'frontend_theme' => 'Front-end theme',
		'apply_tip' => 'Click to apply this theme',
		'author' => 'Author: ',
		'updated' => 'Updated: ',
		'mail' => 'Email: ',
		'weburl' => 'Support: '
	),
	'err' => array
	(
		'theme_failed' => 'Failed to apply the theme.',
		'settings_title' => 'Please enter the page title.',
		'category_name' => 'Please enter the category name.',
		'bad_param' => 'Invalid parameter [ {arg} ].',
		'title' => 'Please enter a title.',
		'select_category' => 'Please select a category.',
		'body' => 'Please enter the content.',
		'action' => 'Please select an action.',
		'save_failed' => 'Failed to save. Please try again.',
		'unselected' => 'No item selected.',
		'no_tag_modified' => 'No tag was modified.',
		'nav_title' => 'Please enter a title.',
		'nav_url' => 'Please enter a link URL.',
		'nav_type' => 'No link type selected.',
		'nav_unselected' => 'No record selected.',
		'invalid_request' => 'Invalid request.'
	),
	//Module metadata overrides
	'meta' => array
	(
		'basic' => array
		(
			'name' => 'Content',
			'desc' => 'Content module providing categories and content management.'
		),
		'menus' => array
		(
			'fc.settings' => 'Settings',
			'fc.category.select' => 'Categories',
			'fc.category.insert' => 'Add category',
			'fc.content.select' => 'Contents',
			'fc.content.insert' => 'Add content',
			'fc.page.select' => 'Pages',
			'fc.page.insert' => 'Add page',
			'fc.tags.select' => 'Tags',
			'fc.navigate.select' => 'Navigation'
		),
		'rights' => array
		(
			'content.settings' => 'Configure settings',
			'content.category.select' => 'View categories',
			'content.category.insert' => 'Add categories',
			'content.category.update' => 'Edit categories',
			'content.category.order' => 'Order categories',
			'content.category.delete' => 'Delete categories',
			'content.select' => 'View content',
			'content.insert' => 'Add content',
			'content.update' => 'Edit content',
			'content.delete' => 'Delete content',
			'content.page.select' => 'View pages',
			'content.page.insert' => 'Add pages',
			'content.page.update' => 'Edit pages',
			'content.page.delete' => 'Delete pages',
			'content.tags.select' => 'View tags',
			'content.tags.update' => 'Edit tags',
			'content.tags.delete' => 'Delete tags',
			'content.navigate.select' => 'View navigation',
			'content.navigate.insert' => 'Add navigation',
			'content.navigate.update' => 'Edit navigation',
			'content.navigate.delete' => 'Delete navigation'
		)
	)
);
?>
