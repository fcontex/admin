<?php
/***
 * 系统模块语言包（简体中文）
 * 键名使用点号分层，取值用 $L->get('system.logs.title')
 * meta 段为模块名/菜单名/权限名的覆盖值，结构固定，不参与点号取值
*/
return array
(
	'common' => array
	(
		'yes' => '确定',
		'no' => '取消',
		'empty' => '暂无记录。',
		'select' => '请选择记录。',
		'action' => '请选择操作。',
		'invalid' => '无效参数 [ {arg} ]。',
		'delete_confirm' => '确定删除[ #{ids} ]？',
		'no_rights' => '没有操作权限。',
		'save' => '保存更改',
		'discard' => '放弃更改',
		'discard_confirm' => '放弃添加并关闭窗口？'
	),
	'shell' => array
	(
		'title' => '系统控制台',
		'start' => '开始',
		'show_desktop' => '显示桌面',
		'visit_site' => '访问前端',
		'skin' => '皮肤设置',
		'logout' => '退出登录',
		'logout_confirm' => '确定退出登录？',
		'edit_user' => '编辑用户',
		'guest' => '游客'
	),
	'settings' => array
	(
		'title' => '平台配置',
		'site_name' => '平台名称',
		'site_domain' => '平台域名',
		'site_language' => '界面语言',
		'site_language_tip' => '站点默认界面语言，用户可在个人资料中单独设置',
		'domainlock' => '域名锁定',
		'domainlock_tip' => '其他域名访问时重定向到此域名',
		'rewrite' => '路径重写',
		'rewrite_tip' => '启用URL路径重写（伪静态）',
		'page_title' => '页面标题',
		'keywords' => '页面关键字',
		'description' => '页面描述',
		'counter' => '统计代码',
		'copyright' => '版权信息',
		'pagesize' => '页面大小',
		'pagesize_tip' => '前端列表页每页显示的信息数量',
		'email' => '发件箱地址',
		'email_tip' => '用于发送系统邮件的发件箱地址',
		'emailserver' => '邮件服务器',
		'emailserver_tip' => '发件箱使用的SMTP服务器地址',
		'emailpassword' => '邮件登录密码',
		'emailpassword_tip' => '发件箱登录服务器的验证密码'
	),
	'cache' => array
	(
		'title' => '缓存管理',
		'select_dir' => '请选择目录。',
		'clean_confirm' => '确定清理所选目录？',
		'select' => '选择',
		'clean' => '清理',
		'empty' => '没有找到缓存。',
		'select_all' => '全选',
		'clean_selected' => '清理所选',
		'cachetime' => '前端缓存更新周期（秒）',
		'save' => '保存'
	),
	'modules' => array
	(
		'title' => '模块管理',
		'set_default' => '设为默认',
		'update' => '更新',
		'disable' => '禁用',
		'enable' => '启用',
		'default_tag' => ' [默认模块]',
		'author' => '作者：',
		'official' => '官方：',
		'updated' => '更新：'
	),
	'files' => array
	(
		'title' => '附件管理',
		'batch' => '批量操作',
		'delete' => '删除',
		'apply' => '应用',
		'all_types' => '全部类型',
		'image' => '图像',
		'video' => '视频',
		'audio' => '音频',
		'document' => '文档',
		'archive' => '压缩文件',
		'filter' => '筛选',
		'reset' => '重置',
		'col_file' => '文件',
		'col_size' => '大小',
		'col_url' => '链接',
		'col_hits' => '下载',
		'col_date' => '日期',
		'remote' => '远程文件',
		'view' => '查看',
		'upload_new' => '上传新文件',
		'local' => '本地',
		'server' => '已上传',
		'network' => '网络',
		'local_title' => '本地计算机上的文件',
		'server_title' => '已上传到服务器的文件',
		'network_title' => '网络远程文件',
		'search' => '搜索',
		'all_files' => '所有文件',
		'image_count' => '图像 ({count})',
		'uploading' => '文件上传中...',
		'upload_done' => '上传完成：成功{ok}个，失败{fail}个。&nbsp;&nbsp;点击继续上传',
		'upload_fail' => '上传失败：{name}',
		'size_exceed' => '文件大小超过限制：{name}',
		'max_files' => '最多可选择20个文件同时上传',
		'size_limit' => '单个文件大小限制：{size}MB。',
		'allow_types' => '允许文件类型：{types}',
		'url' => 'URL',
		'file_title' => '标题',
		'name' => '名称',
		'align' => '对齐',
		'align_none' => '无',
		'align_left' => '左',
		'align_center' => '中',
		'align_right' => '右'
	),
	'skins' => array
	(
		'title' => '控制台皮肤',
		'apply' => '点击应用皮肤',
		'author' => '作者：',
		'updated' => '更新时间：',
		'mail' => '邮件地址：',
		'official' => '官方支持：'
	),
	'error' => array
	(
		'title' => '错误信息',
		'refresh' => '刷新'
	),
	'notfound' => array
	(
		'title' => '页面不存在',
		'back' => '返回首页'
	),
	'js' => array
	(
		'refresh' => '刷新',
		'min' => '最小化',
		'max' => '最大化',
		'close' => '关闭',
		'ok' => '确定',
		'cancel' => '取消',
		'tip' => '系统提示',
		'error' => '错误提示',
		'loading' => '执行中...',
		'success' => '执行成功。',
		'bad_response' => '无效的服务器响应。',
		'use' => '使用',
		'add_file' => '添加文件',
		'insert_attachment' => '插入附件',
		'html_source' => 'HTML 源码',
		'bold' => '加粗',
		'italic' => '斜体',
		'underline' => '下划线',
		'strike' => '删除线',
		'list' => '列表',
		'indent' => '缩进',
		'blockquote' => '引用',
		'code_block' => '代码块',
		'link' => '链接',
		'image' => '插入图片',
		'clean' => '清除格式',
		'header' => '标题',
		'align' => '对齐',
		'color' => '文字颜色',
		'background' => '背景颜色'
	),
	'err' => array
	(
		'menu_rights' => '菜单权限未声明：{list}。',
		'core_disable' => '核心模块不允许禁用。',
		'default_disable' => '默认模块不允许禁用，请先将其他模块设为默认。',
		'module_missing' => '模块 [ {name} ] 未安装。',
		'skin_failed' => '皮肤设置失败。',
		'bad_param' => '错误的参数。',
		'bad_param_arg' => '错误的参数[ {arg} ]。',
		'empty_filename' => '请输入文件名。',
		'delete_failed' => '删除附件失败。',
		'invalid_request' => '无效请求。',
		'csrf' => '会话校验失败，请刷新页面后重试。',
		'db_title' => '数据库连接失败',
		'db_fail' => '数据库连接失败，请检查 store/config/system.database.php 中的连接参数。'
	),
	'logs' => array
	(
		'title' => '操作日志',
		'user' => '用户',
		'filter' => '筛选',
		'reset' => '重置',
		'event' => '事件',
		'ip' => 'IP',
		'time' => '时间',
		'delete' => '删除',
		'empty' => '暂无记录。',
		'batch' => '批量操作',
		'apply' => '应用',
		'clear_all' => '全部清理',
		'confirm_select' => '请选择记录。',
		'confirm_delete' => '确定删除[ #{ids} ]？',
		'confirm_action' => '请选择操作。'
	),
	'page' => array
	(
		'size' => '{size}条/页',
		'total' => '共{total}条',
		'first' => '首页',
		'prev' => '上一页',
		'next' => '下一页',
		'last' => '末页',
		'number' => '第{page}页'
	),
	'upload' => array
	(
		'no_file' => '没有选择文件',
		'bad_path' => '保存文件路径错误，PATH：{path}',
		'bad_suffix' => '文件类型不正确',
		'size_limit' => '上传文件大小超出限制，最大支持：{size}M',
		'err_ini' => '文件大小超过服务器限制 (upload_max_filesize)，请联系管理员',
		'err_form' => '文件大小超过表单限制 (MAX_FILE_SIZE)',
		'err_partial' => '文件只有部分被上传',
		'err_nofile' => '没有文件被上传',
		'err_tmp' => '找不到临时文件夹',
		'err_write' => '文件写入失败，请检查目录权限',
		'err_ext' => '上传被 PHP 扩展阻止',
		'err_code' => '上传文件出错，代号：{code}',
		'mkdir' => '创建上传目录失败，请检查 store 目录权限。',
		'move' => '上传文件失败，检查是否有权限。'
	),
	'date' => array
	(
		'today' => '今天 {time}',
		'yesterday' => '昨天 {time}',
		'before_yesterday' => '前天 {time}'
	),
	//模块元数据覆盖：模块名、描述、菜单项、权限名
	'meta' => array
	(
		'basic' => array
		(
			'name' => '系统配置',
			'desc' => '系统核心，提供基础运行库、模块控制、全局配置、栏目管理等最核心的功能。'
		),
		'menus' => array
		(
			'fc.settings' => '平台配置',
			'fc.modules' => '模块管理',
			'fc.cache' => '缓存管理',
			'fc.files' => '附件管理',
			'fc.logs' => '操作日志'
		),
		'rights' => array
		(
			'system.login' => '控制台登录',
			'system.site.select' => '配置查看',
			'system.site.update' => '配置更新',
			'system.modules.select' => '模块查看',
			'system.modules.insert' => '模块安装',
			'system.modules.update' => '模块更新',
			'system.modules.disable' => '模块禁用',
			'system.modules.order' => '模块排序',
			'system.modules.delete' => '模块卸载',
			'system.logs.select' => '日志查看',
			'system.logs.delete' => '日志清理',
			'system.logs.ip' => '日志IP查看',
			'system.file.select' => '附件查看',
			'system.file.update' => '附件更新',
			'system.file.delete' => '附件删除',
			'system.file.upload' => '上传文件',
			'system.cache' => '缓存管理'
		)
	)
);
?>
