<?php
/***
 * 消息模块语言包（English）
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
		'view' => 'View',
		'filter' => 'Filter',
		'reset' => 'Reset',
		'batch' => 'Bulk actions',
		'apply' => 'Apply',
		'submit_update' => 'Save changes',
		'cancel_update' => 'Discard changes',
		'discard_confirm' => 'Discard the changes and close this window?'
	),
	'field' => array
	(
		'name' => 'Name',
		'email' => 'Email',
		'url' => 'Website',
		'ip' => 'IP address',
		'time' => 'Time',
		'content' => 'Content',
		'check' => 'Review',
		'approved' => 'Approved',
		'blocked' => 'Blocked'
	),
	'gbook' => array
	(
		'select_title' => 'Messages',
		'update_title' => 'Edit message'
	),
	'comment' => array
	(
		'select_title' => 'Comments',
		'update_title' => 'Edit comment'
	),
	'settings' => array
	(
		'title' => 'Interactions',
		'comment' => 'Comments',
		'comment_disable' => 'Disable comments site-wide',
		'gbook' => 'Guestbook',
		'gbook_disable' => 'Disable guestbook submissions',
		'save' => 'Save changes',
		'discard' => 'Discard changes'
	),
	'err' => array
	(
		'unselected' => 'No item selected.',
		'select_record' => 'Please select a record.',
		'invalid_request' => 'Invalid request.'
	),
	//Module metadata overrides
	'meta' => array
	(
		'basic' => array
		(
			'name' => 'Messages',
			'desc' => 'Message module providing guestbook and article comments.'
		),
		'menus' => array
		(
			'fc.settings' => 'Settings',
			'fc.gbook.select' => 'Messages',
			'fc.comment.select' => 'Comments'
		),
		'rights' => array
		(
			'message.settings' => 'Configure settings',
			'gbook.select' => 'View messages',
			'gbook.update' => 'Edit messages',
			'gbook.delete' => 'Delete messages',
			'comment.select' => 'View comments',
			'comment.update' => 'Edit comments',
			'comment.delete' => 'Delete comments'
		)
	)
);
?>
