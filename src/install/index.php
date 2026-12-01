<?php
include '../module/startup.php';

//安装语言：URL参数 > 安装Cookie > 未选择（先显示语言选择页）
$installLangs = array();
foreach (glob(dirname(__FILE__).'/lang/*.php') as $file)
{
	$code = strtolower(basename($file, '.php'));
	if (preg_match('/^[a-z]{2}(-[a-z]{2})?$/', $code)) $installLangs[] = $code;
}
sort($installLangs);
if (empty($installLangs)) $installLangs = array('zh-cn');
//默认语言置首
if (($idx = array_search('zh-cn', $installLangs)) !== FALSE)
{
	unset($installLangs[$idx]);
	array_unshift($installLangs, 'zh-cn');
}

$installLang = '';
if (isset($_GET['lang']))
{
	$code = strtolower(str_replace('_', '-', $_GET['lang']));
	if (in_array($code, $installLangs)) $installLang = $code;
}
if ($installLang == '' && isset($_COOKIE['fc_install_lang']))
{
	$code = strtolower(str_replace('_', '-', $_COOKIE['fc_install_lang']));
	if (in_array($code, $installLangs)) $installLang = $code;
}
$mode = $A->strGet('m');
if ($installLang == '' && $mode != '')
{
	//安装请求本身未带语言时使用默认语言，避免向导中途因Cookie缺失而中断
	$installLang = in_array('zh-cn', $installLangs) ? 'zh-cn' : $installLangs[0];
}

$LANG = array();
if ($installLang != '')
{
	setcookie('fc_install_lang', $installLang, time() + 2592000, '/');
	$LANG = include dirname(__FILE__).'/lang/'.$installLang.'.php';
}

//安装向导文案取值
function t($key, $vars = array())
{
	global $LANG;
	$text = isset($LANG[$key]) ? $LANG[$key] : $key;
	foreach ($vars as $k => $v)
	{
		$text = strtr($text, array('{'.$k.'}' => $v));
	}
	return $text;
}

if (!empty($mode))
{
	//准备数据
	$info = array
	(
		'db_base' => $A->strPost('db_base'),
		'db_host' => $A->strPost('db_host'),
		'db_user' => $A->strPost('db_user'),
		'db_pass' => $A->strPost('db_pass'),
		'db_pfix' => $A->strPost('db_pfix'),
		'us_name' => $A->strPost('us_name'),
		'us_pass' => $A->strPost('us_pass'),
	);
	if (!preg_match('/^[A-Za-z0-9_]+$/', $info['db_pfix']))
	{
		exit('ERR|'.t('err_pfix'));
	}
	$sql = str_replace('fc_', $info['db_pfix'], file_get_contents('mysql.sql'));
	preg_match_all('/CREATE TABLE[^;]+?;/', $sql, $creates);
	$creates = $creates[0];
	preg_match_all('/INSERT INTO[\s\S]+?\);/', $sql, $inserts);
	$inserts = $inserts[0];
	
	//连接数据库
	$db = new DBDriverPdo();
	$db->charset = 'utf8mb4';
	$db->connect($info['db_base'], $info['db_user'], $info['db_pass'], $info['db_host']);
	if (!$db->connected())
	{
		exit('ERR|'.t('err_connect'));
	}
	else
	{
		//执行SQL语句
		$sqls = array_merge($creates, $inserts);
		try
		{
			foreach ($sqls as $sql)
			{
				$db->exec($sql);
			}
		}
		catch (PDOException $e)
		{
			exit('ERR|'.t('err_sql').'<br />'.htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8').'<br /><br />'.$sql.'<br /><br />'.t('err_sql_help', array('base' => $info['db_base'])));
		}
		
		//更新配置
		$config = $A->loadConfig('system.database');
		$config['DB_BASE'] = $info['db_base'];
		$config['DB_HOST'] = $info['db_host'];
		$config['DB_USER'] = $info['db_user'];
		$config['DB_PASS'] = $info['db_pass'];
		$config['DB_CHAR'] = 'utf8mb4';
		$config['DB_HOLD'] = TRUE;
		$config['DB_PFIX'] = $info['db_pfix'];
		$A->saveConfig('system.database', $config);
		
		//刷新驱动内的表前缀缓存，否则本次请求仍会沿用安装前的旧前缀
		FCDataBaseDriver::setPrefix($info['db_pfix']);
		
		//更新管理员（前端提交的是 md5 后的口令串 服务端再做散列存储）
		//注意：update() 内部经 tableName() 自动加表前缀，这里必须传裸表名，否则会拼成 fc_fc_user
		$db->update('user', array
		(
			'us_username' => $info['us_name'],
			'us_password' => password::hash(md5($info['us_pass'])),
			'us_lang' => $installLang
		), array('us_id' => 1));
		
		//保存站点默认界面语言（站点配置为自动化配置，合并写入不覆盖其它项）
		$site = $A->loadConfig('system.settings');
		if (!is_array($site)) $site = array();
		$site['language'] = $installLang;
		$A->saveConfig('system.settings', $site);
		
		//重置共享数据对象以使用新的数据库配置
		FCApplication::resetDataBase();
		
		//执行模块安装回调（创建各模块数据表）
		//只遍历目录：module/ 下还有 index.php、startup.php 等文件，对它们拼路径会触发 open_basedir 警告
		$handle = opendir(PATH_MODULES);
		while (($name = readdir($handle)) !== false)
		{
			if ($name == '.' || $name == '..') continue;
			if (!preg_match('/^[a-z0-9_]+$/i', $name)) continue;
			if (!is_dir(PATH_MODULES.$name)) continue;
			$file = PATH_MODULES.$name.'/module.php';
			if (!is_file($file)) continue;
			include $file;
			$class = 'FCModule'.ucfirst($name);
			if (class_exists($class) && method_exists($class, 'install'))
			{
				$module = new $class();
				$module->install();
			}
		}
		closedir($handle);
		
		//清理文件
		@$A->cleanDirectory('../install', TRUE);
		echo('YES|'.t('success'));
	}
}
else
{
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo SYSTEM_NAME.' '.SYSTEM_VERSION.' '.t('title'); ?></title>
<link rel="stylesheet" type="text/css" href="images/style.css" />
<script type="text/javascript" src="images/jquery.js"></script>
<script type="text/javascript">
var MSG = <?php echo json_encode(array
(
	'db_base' => t('err_db_base'),
	'db_host' => t('err_db_host'),
	'db_user' => t('err_db_user'),
	'db_pass' => t('err_db_pass'),
	'db_pfix' => t('err_db_pfix'),
	'us_name' => t('err_us_name'),
	'us_pass' => t('err_us_pass'),
	'us_pass2' => t('err_us_pass2'),
	'pass_diff' => t('err_pass_diff'),
	'installing' => t('installing'),
	'timeout' => t('timeout'),
	'invalid_response' => t('invalid_response')
), JSON_UNESCAPED_UNICODE); ?>;

function install()
{
	$('#tips_2').html('');
		
	if ($.trim($('#db_base').val()) == '')
	{
		$('#tips_2').html(MSG.db_base);
		$('#db_base').focus();
		return;
	}
	else if ($.trim($('#db_host').val()) == '')
	{
		$('#tips_2').html(MSG.db_host);
		$('#db_host').focus();
		return;
	}
	else if ($.trim($('#db_user').val()) == '')
	{
		$('#tips_2').html(MSG.db_user);
		$('#db_user').focus();
		return;
	}
	else if ($.trim($('#db_pass').val()) == '')
	{
		$('#tips_2').html(MSG.db_pass);
		$('#db_pass').focus();
		return;
	}
	else if ($.trim($('#db_pfix').val()) == '')
	{
		$('#tips_2').html(MSG.db_pfix);
		$('#db_pfix').focus();
		return;
	}
	else if ($.trim($('#us_name').val()) == '')
	{
		$('#tips_2').html(MSG.us_name);
		$('#us_name').focus();
		return;
	}
	else if ($.trim($('#us_pass').val()) == '')
	{
		$('#tips_2').html(MSG.us_pass);
		$('#us_pass').focus();
		return;
	}
	else if ($.trim($('#us_pass_2').val()) == '')
	{
		$('#tips_2').html(MSG.us_pass2);
		$('#us_pass_2').focus();
		return;
	}
	else if ($('#us_pass_2').val() != $('#us_pass').val())
	{
		$('#tips_2').html(MSG.pass_diff);
		$('#us_pass_2').select();
		return;
	}
		
	$.ajax
	({
		type       : 'post',
		url        : '?m=GO',
		cache      : false,
		data       : $('#form_install').serialize(),
		beforeSend : function(XMLHttpRequest)
		{
			$('#tips_3').html(MSG.installing);
			$('#step_2').slideUp(300);
			$('#step_3').slideDown(300);
		},
		success    : function(data, textStatus)
		{
			var a = data ? data.split('|') : [MSG.invalid_response];
			if (a[0] == 'YES')
			{
				$('#tips_3').html(a[1]);
				$('#button_3_1').show(100);
			}
			else if (a[0] == 'ERR')
			{
				$('#tips_3').html(a[1]);
				$('#button_3_0').show(100);
			}
			else
			{
				$('#tips_3').html(data);
				$('#button_3_0').show(100);
			}
		},
		error     : function(XMLHttpRequest, textStatus, errorThrown)
		{
			$('#tips_3').html(MSG.timeout);
			$('#button_3_0').show(100);
		}
	});
}
$(function()
{
	$('#button_1').click(function()
	{
		$('#step_1').slideUp(300);
		$('#step_2').slideDown(300);
	});
	
	$('#button_3_0').click(function()
	{
		$('#tips_2').html('');
		$('#button_3_0').hide();
		$('#step_3').slideUp(300);
		$('#step_2').slideDown(300);
	});
});
</script>
</head>

<body>
	<div class="backimgMask"></div>
	<div id="backimg"></div>
	<div class="toper w_700 filter_8">
		<h1><?php echo t('welcome', array('name' => SYSTEM_NAME.' '.SYSTEM_VERSION)); ?></h1>
		<p><?php echo t('slogan'); ?></p> 
	</div>
	<div class="content w_700 filter_8">
	
		<div id="step_0" class="steps" style="display:<?php echo $installLang == '' ? 'block' : 'none'; ?>;">
			<h2><?php echo t('lang_title'); ?></h2>
			<p><?php echo t('lang_tip'); ?></p>
			<div class="button">
				<?php
				foreach ($installLangs as $locale)
				{
				?>
				<a class="button" href="?lang=<?php echo $locale; ?>"><?php echo $locale == 'zh-cn' ? '简体中文' : ($locale == 'en-us' ? 'English' : $locale); ?></a>
				<?php
				}
				?>
			</div>
			<div class="clear"></div>
		</div>
		
		<div id="step_1" class="steps" style="display:<?php echo $installLang != '' ? 'block' : 'none'; ?>;">
			<h2><?php echo t('license_title'); ?></h2>
			<?php echo t('license_text'); ?>
			Copyright (c) 2012-2026 Alan
			<div class="button"><a class="button" id="button_1"><?php echo t('agree'); ?></a></div>
			<div class="clear"></div>
		</div>
		
		<div id="step_2" class="steps">
			<form id="form_install" method="post" action="?" onsubmit="install('s');return false;">
				<h2><?php echo t('db_title'); ?></h2>
				<dl>
					<dt><?php echo t('db_base'); ?></dt>
					<dd style="height:80px;"><input type="text" class="text" name="db_base" id="db_base" /><br /><span id="db_base_tips"><?php echo t('db_base_tips'); ?></span></dd>
					<dt><?php echo t('db_host'); ?></dt>
					<dd><input type="text" class="text" name="db_host" id="db_host" value="127.0.0.1" /></dd>
					<dt><?php echo t('db_user'); ?></dt>
					<dd><input type="text" class="text" name="db_user" id="db_user" value="root" /></dd>
					<dt><?php echo t('db_pass'); ?></dt>
					<dd><input type="text" class="text" name="db_pass" id="db_pass" /></dd>
					<dt><?php echo t('db_pfix'); ?></dt>
					<dd><input type="text" class="text" name="db_pfix" id="db_pfix" value="fc_" /></dd>
				</dl>
				<div class="clear"></div>
				<h2><?php echo t('admin_title'); ?></h2>
				<dl>
					<dt><?php echo t('us_name'); ?></dt>
					<dd><input type="text" class="text" name="us_name" id="us_name" value="admin" /></dd>
					<dt><?php echo t('us_pass'); ?></dt>
					<dd><input type="password" class="text" name="us_pass" id="us_pass" /></dd>
					<dt><?php echo t('us_pass2'); ?></dt>
					<dd><input type="password" class="text" id="us_pass_2" /></dd>
				</dl>
				<div class="clear"></div>
				<div class="button"><a class="button" id="button_2" onclick="install('s');"><?php echo t('install_button'); ?></a></div>
				<div class="clear"></div>
				<div style="display:none;"><input type="submit" /></div>
				<div id="tips_2"></div>
			</form>
		</div>
		
		<div id="step_3" class="steps">
			<div id="tips_3"></div>
			<div class="button">
				<a class="button" id="button_3_0" style="display:none;"><?php echo t('back'); ?></a>
				<a class="button" id="button_3_1" onclick="location.href='../?system.html';" style="display:none;"><?php echo t('finish'); ?></a>
			</div>
			<div class="clear"></div>
		</div>
		
	</div>

</body>
</html>
<?php
}
?>
