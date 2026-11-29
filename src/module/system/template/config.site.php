<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('system.settings.title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system'); ?>
<script type="text/javascript">
function settings(mode, args)
{
	switch (mode)
	{
		case 'fc.settings':
			$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, $('#form_detail').serialize());
			break;
		default:
			$$.alert({text : $$.lang('system.common.invalid', {arg:mode})});
			break;
	}
	
	return false;
}

</script>
</head>
<body>
<?php
$site = $A->site;
?>
<form autocomplete="off" id="form_detail" name="form_detail" method="post" action="###" onsubmit="return settings('fc.settings');">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<th><?php echo $L->get('system.settings.site_language'); ?></th>
		<td>
			<select name="site_language">
				<?php
				foreach ($L->available() as $locale)
				{
				?>
				<option value="<?php echo $locale; ?>"<?php if (isset($site['site_language']) ? $site['site_language'] == $locale : $locale == 'zh-cn') echo ' selected="selected"'; ?>><?php echo language::name($locale); ?></option>
				<?php
				}
				?>
			</select><br /><span><?php echo $L->get('system.settings.site_language_tip'); ?></span>
		</td>
	</tr>	
	<tr>
		<th><?php echo $L->get('system.settings.site_name'); ?></th>
		<td><input class="text" type="text" name="site_name" id="site_name" value="<?php echo isset($site['site_name']) ? $site['site_name'] : ''; ?>" /></td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.site_domain'); ?></th>
		<td><input class="text" type="text" name="site_domain" id="site_domain" value="<?php echo isset($site['site_domain']) ? $site['site_domain'] : ''; ?>" /></td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.domainlock'); ?></th>
		<td>
			<input type="checkbox" class="checkbox" value="1" name="site_domainlock" id="site_domainlock"<?php if(isset($site['site_domainlock']) && $site['site_domainlock'])echo ' checked="checked"'; ?> /> <label for="site_domainlock"><?php echo $L->get('system.settings.domainlock_tip'); ?></label>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.rewrite'); ?></th>
		<td>
			<input type="checkbox" class="checkbox" value="1" name="site_rewrite" id="site_rewrite"<?php if(isset($site['site_rewrite']) && $site['site_rewrite'])echo ' checked="checked"'; ?> /> <label for="site_rewrite"><?php echo $L->get('system.settings.rewrite_tip'); ?></label>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.page_title'); ?></th>
		<td>
			<input type="text" value="<?php echo isset($site['site_title']) ? $site['site_title'] : ''; ?>" class="text" name="site_title" id="site_title" />
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.keywords'); ?></th>
		<td>
			<textarea name="site_keywords" id="site_keywords"><?php echo isset($site['site_keywords']) ? $site['site_keywords'] : ''; ?></textarea>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.description'); ?></th>
		<td>
			<textarea name="site_description" id="site_description"><?php echo isset($site['site_description']) ? $site['site_description'] : ''; ?></textarea>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.counter'); ?></th>
		<td>
			<textarea name="site_counter" id="site_counter"><?php echo isset($site['site_counter']) ? $site['site_counter'] : ''; ?></textarea>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.copyright'); ?></th>
		<td>
			<textarea name="site_copyright" id="site_copyright"><?php echo isset($site['site_copyright']) ? $site['site_copyright'] : ''; ?></textarea>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.pagesize'); ?></th>
		<td>
			<input type="text" class="text" name="site_pagesize" value="<?php echo isset($site['site_pagesize']) ? $site['site_pagesize'] : ''; ?>" /><br />
			<span><?php echo $L->get('system.settings.pagesize_tip'); ?></span>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.email'); ?></th>
		<td>
			<input type="text" value="<?php echo isset($site['site_email']) ? $site['site_email'] : ''; ?>" class="text" name="site_email" /><br /><span><?php echo $L->get('system.settings.email_tip'); ?></span>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.emailserver'); ?></th>
		<td>
			<input type="text" autocomplete="off" value="" class="text" name="site_emailserver" id="site_emailserver" /><br /><span><?php echo $L->get('system.settings.emailserver_tip'); ?></span>
			<script type="text/javascript">$(function(){setTimeout(function(){$('#site_emailserver').val('<?php echo isset($site['site_emailserver']) ? $site['site_emailserver'] : ''; ?>');},200)});</script>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.emailpassword'); ?></th>
		<td>
			<input type="password" autocomplete="off" value="" class="text" name="site_emailpassword" id="site_emailpassword" /><br /><span><?php echo $L->get('system.settings.emailpassword_tip'); ?></span>
			<script type="text/javascript">$(function(){setTimeout(function(){$('#site_emailpassword').val('<?php echo isset($site['site_emailpassword']) ? $site['site_emailpassword'] : ''; ?>');},200)});</script>
		</td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('system.common.save'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('system.common.discard'); ?>" onclick="$$.confirm({text:$$.lang('system.common.discard_confirm'), ok:function(){top.naviShut('system/fc.settings');}, icon:'WAR'});" /></td></tr>
</table>
</form>
</body>
</html>
