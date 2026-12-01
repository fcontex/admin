<?php
/***
 * 内容模块语言包（简体中文）
 * 键名使用点号分层，取值用 $L->get('content.common.empty')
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
		'edit' => '修改',
		'refresh' => '刷新',
		'batch' => '批量操作',
		'apply' => '应用',
		'filter' => '筛选',
		'reset' => '重置',
		'required' => '必填',
		'submit_insert' => '确认添加',
		'submit_update' => '确认修改',
		'cancel_insert' => '放弃添加',
		'cancel_update' => '放弃修改',
		'discard_confirm' => '放弃添加并关闭窗口？'
	),
	'content' => array
	(
		'select_title' => '查看内容',
		'insert_title' => '添加信息',
		'update_title' => '编辑内容',
		'col_title' => '标题',
		'col_category' => '所属分类',
		'col_status' => '状态',
		'col_updated' => '最后更新',
		'main_title' => '主标题',
		'subtitle' => '副标题',
		'download' => '下载地址',
		'category' => '栏目',
		'category_placeholder' => '=选择栏目=',
		'cover' => '封面',
		'set_cover' => '设置封面',
		'clear' => '清除',
		'pictures' => '多图',
		'add_picture' => '添加图片',
		'tags' => '标签',
		'tags_tip' => '手工输入时逗号分隔',
		'no_tags' => '暂无标签',
		'close' => '关闭',
		'summary' => '摘要',
		'summary_auto' => '自动从正文中截取摘要',
		'body' => '内容',
		'publish_time' => '发布时间',
		'publish_time_tip' => '必填 发布时按此时间倒排序',
		'attributes' => '附加属性',
		'draft' => '草稿',
		'fixed' => '置顶',
		'unfixed' => '取消置顶',
		'allow_comment' => '允许评论',
		'custom_seo' => '自定义SEO属性',
		'custom_page_seo' => '自定义页面SEO属性',
		'seo_title' => '页面标题',
		'seo_keywords' => '页面关键字',
		'seo_description' => '页面描述',
		'all_categories' => '全部分类',
		'all_status' => '全部状态',
		'uncategorized' => '无',
		'published' => '已发布'
	),
	'category' => array
	(
		'select_title' => '查看栏目',
		'insert_title' => '添加栏目',
		'update_title' => '编辑栏目',
		'name' => '栏目名称',
		'type' => '栏目类型',
		'type_normal' => '普通栏目',
		'type_link' => '链接地址',
		'url' => '链接地址',
		'target' => '打开方式',
		'target_self' => '默认窗口打开',
		'target_blank' => '新窗口打开',
		'parent' => '上级栏目',
		'parent_none' => '=无上级栏目=',
		'desc' => '栏目描述',
		'expand' => '展开',
		'show' => '显示',
		'has_children_tip' => '有子栏目的栏目不允许修改此项。',
		'empty' => '没有添加栏目。',
		'add_now' => '立即添加',
		'type_tag_category' => '栏目',
		'type_tag_link' => '链接'
	),
	'page' => array
	(
		'select_title' => '查看页面',
		'insert_title' => '添加页面',
		'update_title' => '编辑页面',
		'title' => '标题',
		'uncategorized' => '未分类'
	),
	'tags' => array
	(
		'select_title' => '标签管理',
		'save' => '保存更改',
		'delete_selected' => '删除所选'
	),
	'navigate' => array
	(
		'select_title' => '导航管理',
		'order' => '排序：',
		'title' => '标题：',
		'url' => 'URL：',
		'target_new' => '新窗口',
		'enable' => '启用',
		'delete' => '删除',
		'empty' => '还没有添加导航。',
		'save' => '保存更改',
		'add' => '添加导航',
		'add_new' => '添加新导航',
		'type' => '类型：',
		'type_custom' => '自定义',
		'type_category' => '栏目',
		'type_page' => '页面',
		'category' => '栏目：',
		'page' => '页面：',
		'confirm' => '确认',
		'discard' => '放弃',
		'delete_confirm' => '确定删除导航？',
		'url_tip' => '如：http://www.fcontex.com'
	),
	'settings' => array
	(
		'site_info' => '站点信息',
		'html_title' => '页面标题',
		'html_keywords' => '页面关键字',
		'html_description' => '页面描述',
		'html_counter' => '统计代码',
		'copyright' => '版权信息',
		'page_size' => '列表分页大小',
		'page_size_tip' => '前台列表、搜索、标签页每页显示的条数'
	),
	'theme' => array
	(
		'settings_title' => '参数配置',
		'frontend_theme' => '前端主题',
		'apply_tip' => '点击应用主题',
		'author' => '作者：',
		'updated' => '更新时间：',
		'mail' => '邮件地址：',
		'weburl' => '官方支持：'
	),
	'err' => array
	(
		'theme_failed' => '主题设置失败。',
		'settings_title' => '请输入页面标题。',
		'category_name' => '请输入栏目名称。',
		'bad_param' => '错误的参数[ {arg} ]。',
		'title' => '请输入标题。',
		'select_category' => '请选择栏目。',
		'body' => '请输入内容。',
		'action' => '请选择操作。',
		'save_failed' => '保存失败，请重试。',
		'unselected' => '未选中任何项。',
		'no_tag_modified' => '没有标签被修改。',
		'nav_title' => '请填写标题。',
		'nav_url' => '请填写链接地址。',
		'nav_type' => '没有链接选择类型。',
		'nav_unselected' => '没有选中记录。',
		'invalid_request' => '无效请求。'
	),
	//模块元数据覆盖：模块名、描述、菜单项、权限名
	'meta' => array
	(
		'basic' => array
		(
			'name' => '信息管理',
			'desc' => '内容模块，提供文章栏目分类及内容管理功能。'
		),
		'menus' => array
		(
			'fc.settings' => '参数配置',
			'fc.category.select' => '查看栏目',
			'fc.category.insert' => '添加栏目',
			'fc.content.select' => '查看信息',
			'fc.content.insert' => '添加信息',
			'fc.page.select' => '查看页面',
			'fc.page.insert' => '添加页面',
			'fc.tags.select' => '标签管理',
			'fc.navigate.select' => '导航管理'
		),
		'rights' => array
		(
			'content.settings' => '参数配置',
			'content.category.select' => '栏目查看',
			'content.category.insert' => '栏目添加',
			'content.category.update' => '栏目编辑',
			'content.category.order' => '栏目排序',
			'content.category.delete' => '栏目删除',
			'content.select' => '信息查看',
			'content.insert' => '信息添加',
			'content.update' => '信息编辑',
			'content.delete' => '信息删除',
			'content.page.select' => '页面查看',
			'content.page.insert' => '页面添加',
			'content.page.update' => '页面编辑',
			'content.page.delete' => '页面删除',
			'content.tags.select' => '标签查看',
			'content.tags.update' => '标签编辑',
			'content.tags.delete' => '标签删除',
			'content.navigate.select' => '导航查看',
			'content.navigate.insert' => '导航添加',
			'content.navigate.update' => '导航修改',
			'content.navigate.delete' => '导航删除'
		)
	)
);
?>
