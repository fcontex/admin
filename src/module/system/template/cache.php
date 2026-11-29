<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('system.cache.title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>jquery.ui.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system'); ?>
<script type="text/javascript">
function cache(mode, args)
{
	switch (mode)
	{
		case 'fc.cache.clean':
			args = args || $$.selectval('#cache :checked:enabled[name=select]');
			if (args == '')
			{
				$$.alert({text:$$.lang('system.cache.select_dir')});
				return false;
			}
			$$.confirm({text:$$.lang('system.cache.clean_confirm'), ok:function()
			{
				$$.post('<?php echo $ctrlurl = $R->getCtrlUrl(); ?>?mode=' + mode, {args:args});
			}});
			break;
		case 'fc.cache.time':
			$$.post('<?php echo $ctrlurl; ?>?mode=' + mode, {args:args});
			break;
		default:
			$$.alert({text:$$.lang('system.common.action')});
	}
	
	return false;
}
</script>
</head>
<body>
    
    <ul class="cache" id="cache">
		<?php
		$handle = opendir(PATH_CACHE);
		$i = 0;
		while (($name = readdir($handle)) !== false)
		{
			$dir = PATH_CACHE.$name;
			if ($name == '.' || $name == '..') continue;
		?>
    	<li>
            <span>
            	<input type="checkbox" name="select" id="<?php echo $name; ?>" value="<?php echo $name; ?>" class="checkbox" /> <label for="<?php echo $name; ?>"><?php echo $L->get('system.cache.select'); ?></label> &nbsp; &nbsp;
            	<a href="#" onclick="cache('fc.cache.clean', '<?php echo $name; ?>'); return false;" class="clean"><?php echo $L->get('system.cache.clean'); ?></a>
            </span>
			<b class="<?php echo is_dir($dir) ? 'folder' : 'file'; ?>"><?php echo $name; ?></b>
        </li>
		<?php
			$i++;
		}
		closedir($handle);
		if ($i == 0) echo '<li>'.$L->get('system.cache.empty').'</li>';
		?> 
		<li>
			<span>
				<input type="checkbox" name="check" id="selectall" class="checkbox" onchange="$('#cache :checkbox:enabled[name=select]').prop('checked', !$(this).prop('checked')).click();" /> <label for="selectall"><?php echo $L->get('system.cache.select_all'); ?></label> &nbsp; &nbsp;
				<input type="button" value="<?php echo $L->get('system.cache.clean_selected'); ?>" class="button" onclick="cache('fc.cache.clean');" />
			</span>
			<label for="site_cachetime"><?php echo $L->get('system.cache.cachetime'); ?></label> <input type="text" id="site_cachetime" style="width:4em;" value="<?php echo $A->site['site_cachetime']; ?>" class="text" />&nbsp; <input type="button" value="<?php echo $L->get('system.cache.save'); ?>" class="button" onclick="cache('fc.cache.time', $('#site_cachetime').val());" />
		</li>       
    </ul>
	
</body>
</html>
