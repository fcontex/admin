<?php
/***
 * 用户模块语言包（简体中文）
 * 键名使用点号分层，取值用 $L->get('member.login.account')
*/
return array
(
	'login' => array
	(
		'title' => '系统登录',
		'brand' => '{name} 登录',
		'account' => '账号',
		'password' => '密码',
		'submit' => '登录',
		'forgot' => '忘记密码？',
		'back_home' => '返回首页',
		'help' => '获取 {name} 使用帮助以及二次开发资源：',
		'resources' => '查找在线资源',
		'account_required' => '请输入登录帐户。',
		'password_required' => '请输入登录密码。',
		'checking' => '验证通过，加载控制台...',
		'unknown_error' => '未知错误，请重试。'
	),
	'fetchcode' => array
	(
		'title' => '找回密码',
		'account' => '登录账号',
		'email' => '邮箱地址',
		'submit' => '确定',
		'cancel' => '取消',
		'no_email' => '忘记邮箱账号？联系管理员吧！'
	),
	'resetcode' => array
	(
		'title' => '用户重置密码',
		'username' => '用户名',
		'username_tip' => '为了验证用户名和邮箱一致性，请填写用户名',
		'new_password' => '新密码',
		'confirm_password' => '确认新密码',
		'submit' => '确认',
		'home' => '系统主页'
	),
	'common' => array
	(
		'empty' => '暂无记录。',
		'select' => '请选择记录。',
		'action' => '请选择操作。',
		'invalid' => '无效参数 [ {arg} ]。',
		'delete_confirm' => '确定删除[ #{ids} ]？',
		'delete' => '删除',
		'edit' => '编辑',
		'batch' => '批量操作',
		'apply' => '应用',
		'filter' => '筛选',
		'reset' => '重置',
		'select_all' => '全选',
		'required' => '必填',
		'submit_insert' => '确认添加',
		'submit_update' => '确认修改',
		'cancel_insert' => '放弃添加',
		'cancel_update' => '放弃修改',
		'discard_confirm' => '放弃添加并关闭窗口？'
	),
	'group' => array
	(
		'select_title' => '分组查看',
		'insert_title' => '分组添加',
		'update_title' => '分组编辑',
		'name' => '分组名称',
		'desc' => '分组描述',
		'rights' => '分组权限',
		'col_group' => '用户组',
		'col_desc' => '描述'
	),
	'user' => array
	(
		'select_title' => '用户查看',
		'insert_title' => '用户添加',
		'update_title' => '用户编辑',
		'group' => '所属分组',
		'group_placeholder' => '=选择用户组=',
		'face' => '头像',
		'set_face' => '设置头像',
		'clear' => '清除',
		'username' => '登录帐户',
		'password' => '登录密码',
		'password2' => '确认密码',
		'password_tip' => '不修改请留空',
		'name' => '用户姓名',
		'lang' => '界面语言',
		'lang_follow' => '跟随系统',
		'email' => '邮件地址',
		'phone' => '电话号码',
		'address' => '联系地址',
		'desc' => '用户描述',
		'filter_username' => '用户名',
		'filter_name' => '姓名',
		'col_username' => '用户名',
		'col_group' => '用户组',
		'col_name' => '姓名',
		'col_email' => '邮箱',
		'col_phone' => '电话'
	),
	'err' => array
	(
		'group_name' => '请输入组名称。',
		'bad_param' => '错误的参数[ {arg} ]。',
		'unselected' => '未选中任何项。',
		'select_group' => '请选择用户分组。',
		'account' => '请输入登录帐户。',
		'password' => '请输入登录密码。',
		'password_mismatch' => '两次输入密码不一致。',
		'name' => '请输入用户姓名。',
		'edit_denied' => '没有权限编辑该用户。',
		'username' => '请输入用户名。',
		'passwd' => '请输入密码。',
		'locked' => '重复次数过多，请{wait}分钟后再试。',
		'login_failed' => '用户名或密码不正确，还可以试{left}次。',
		'no_console' => '没有后台登录权限。',
		'account_fill' => '请填写账号。',
		'email_invalid' => '请填写正确的邮箱地址。',
		'account_email' => '账号或邮箱不匹配。',
		'param' => '参数错误。',
		'username_wrong' => '用户名不正确。',
		'user_not_found' => '获取用户失败。',
		'link_expired' => '链接已经过期。',
		'new_password' => '请填写新的密码。',
		'invalid_request' => '无效请求。',
		'reset_user_missing' => '错误：没有找到用户，可能链接已经被使用。',
		'reset_link_expired' => '错误：链接已经过期，请重新找回密码以获取新的地址。'
	),
	'mail' => array
	(
		'sender' => 'Fcontex 官方邮件',
		'subject' => 'Fcontex 系统密码找回服务',
		'intro' => '您好，这是来自<a href="http://www.fcontex.com" target="_blank">Fcontex</a>一封找回密码邮件。<br /><br />',
		'link' => '点击此链接设置新密码：<a href="{url}" target="_blank">{url}</a>',
		'expire' => '<br />15分钟内有效，请尽快修改您的密码。'
	),
	//模块元数据覆盖：模块名、描述、菜单项、权限名
	'meta' => array
	(
		'basic' => array
		(
			'name' => '用户管理',
			'desc' => '用户模块，提供用户管理和权限控制功能。'
		),
		'menus' => array
		(
			'fc.group.select' => '分组查看',
			'fc.group.insert' => '分组添加',
			'fc.user.select' => '用户查看',
			'fc.user.insert' => '用户添加'
		),
		'rights' => array
		(
			'user.group.select' => '分组查看',
			'user.group.insert' => '分组添加',
			'user.group.update' => '分组编辑',
			'user.group.delete' => '分组删除',
			'user.select' => '用户查看',
			'user.insert' => '用户添加',
			'user.update' => '用户编辑',
			'user.delete' => '用户删除'
		)
	)
);
?>
