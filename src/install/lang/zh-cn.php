<?php
/***
 * 安装向导语言包（简体中文）
*/
return array
(
	'title' => '安装程序',
	'welcome' => '欢迎使用 {name} 安装程序',
	'slogan' => '为不一样的界面而生 · 在 AI 开发时代再次进化重生',
	'lang_title' => '选择安装语言',
	'lang_tip' => '安装完成后，后台默认使用该语言；用户可在个人资料中单独修改。',
	'license_title' => '阅读发行协议',
	'license_text' => 'FContex Admin 采用 MIT 许可协议（MIT License）发布，版权由 Alan 持有。<br />
		协议全文请见（本程序发布包内已附带 LICENSE.txt）：<br />
		<a href="../LICENSE.txt" target="_blank">LICENSE.txt</a><br /><br />
		<strong>MIT License</strong><br />
		您可以自由：<br />
			使用、复制、修改、合并、发布、分发、再许可和/或销售本软件的副本，包括商业用途；<br />
		惟须遵守下列条件：<br />
			保留版权声明 — 在所有副本或软件的实质性部分中，须保留上述版权声明与本许可声明。<br />
		免责声明 — 本软件按“现状”提供，不附带任何明示或暗示的担保，包括但不限于适销性、特定用途适用性及非侵权性的担保；在任何情况下，无论基于合同、侵权或其他事由，作者或版权持有人均不对任何索赔、损害或其他责任负责。<br /><br />
		以上为中文意译，如有歧义以英文原文（LICENSE.txt）为准。<br /><br />',
	'agree' => '我已阅读并了解上述许可条款',
	'db_title' => 'MySQL数据库信息',
	'db_base' => '数据库名称：',
	'db_host' => '数据库地址：',
	'db_user' => '数据库用户名：',
	'db_pass' => '数据库密码：',
	'db_pfix' => '数据库表前缀：',
	'db_base_tips' => '请先手动创建该名称的MySQL数据库，创建时：<br />[字符集] 选择“utf8mb4”，<br />[排序规格] 选择“utf8mb4_general_ci”。',
	'admin_title' => '网站管理员信息',
	'us_name' => '管理员账号：',
	'us_pass' => '管理员密码：',
	'us_pass2' => '确认密码：',
	'install_button' => '确认安装',
	'err_db_base' => '错误：请输入数据库名称。',
	'err_db_host' => '错误：请输入数据库地址。',
	'err_db_user' => '错误：请输入数据库用户名。',
	'err_db_pass' => '错误：请输入数据库密码。',
	'err_db_pfix' => '错误：请输入数据表前缀。',
	'err_us_name' => '错误：请输入管理员帐户。',
	'err_us_pass' => '错误：请输入管理员密码。',
	'err_us_pass2' => '错误：请确认管理员密码。',
	'err_pass_diff' => '错误：密码输入不一致。',
	'installing' => '安装中请稍候...',
	'timeout' => '请求超时。',
	'invalid_response' => '无效的服务器响应。',
	'back' => '返回',
	'finish' => '完成',
	'err_pfix' => '安装失败：数据表前缀只能包含字母、数字和下划线。',
	'err_connect' => '安装失败：无法完成数据库初始化，请确认连接信息是否填写正确。',
	'err_sql' => '安装失败：执行语句出错：',
	'err_sql_help' => '请确认：<br />1、数据库连接信息是否正确；<br />2、数据库[{base}]是否已创建，字符集是否为 utf8mb4；<br />3、该库中是否已存在同名数据表（可更换表前缀重试）。',
	'success' => '安装成功，<span style="color:#f00;">请检查并确认[install]目录已被删除。</span>。'
);
?>
