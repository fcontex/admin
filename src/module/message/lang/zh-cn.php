<?php
/***
 * 消息模块语言包（简体中文）
 * 键名使用点号分层，取值用 $L->get('message.common.empty')
*/
return array
(
	'common' => array
	(
		'empty' => '暂无记录。',
		'select' => '请选择记录。',
		'action' => '请选择操作。',
		'invalid' => '无效参数 [ {arg} ]。',
		'delete_confirm' => '确定删除[ #{ids} ]？',
		'delete' => '删除',
		'view' => '查看',
		'filter' => '筛选',
		'reset' => '重置',
		'batch' => '批量操作',
		'apply' => '应用',
		'submit_update' => '确认修改',
		'cancel_update' => '放弃修改',
		'discard_confirm' => '放弃更改并关闭窗口？'
	),
	'field' => array
	(
		'name' => '称呼',
		'email' => '邮箱',
		'url' => '网址',
		'ip' => 'IP地址',
		'time' => '时间',
		'content' => '内容',
		'check' => '审核',
		'approved' => '通过审核',
		'blocked' => '屏蔽'
	),
	'gbook' => array
	(
		'select_title' => '查看留言',
		'update_title' => '留言编辑'
	),
	'comment' => array
	(
		'select_title' => '查看评论',
		'update_title' => '编辑评论'
	),
	'settings' => array
	(
		'title' => '互动设置',
		'comment' => '评论功能',
		'comment_disable' => '关闭全站评论功能',
		'gbook' => '留言功能',
		'gbook_disable' => '关闭留言发表功能',
		'save' => '保存更改',
		'discard' => '放弃更改'
	),
	'err' => array
	(
		'unselected' => '未选中任何项。',
		'select_record' => '请选择记录。',
		'invalid_request' => '无效请求。'
	),
	//模块元数据覆盖：模块名、描述、菜单项、权限名
	'meta' => array
	(
		'basic' => array
		(
			'name' => '消息管理',
			'desc' => '消息模块，提供留言、文章评论等功能。'
		),
		'menus' => array
		(
			'fc.settings' => '参数配置',
			'fc.gbook.select' => '留言管理',
			'fc.comment.select' => '评论管理'
		),
		'rights' => array
		(
			'message.settings' => '参数配置',
			'gbook.select' => '查看留言',
			'gbook.update' => '编辑留言',
			'gbook.delete' => '删除留言',
			'comment.select' => '评论列表',
			'comment.update' => '编辑评论',
			'comment.delete' => '删除评论'
		)
	)
);
?>
