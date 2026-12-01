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
$site = $A->settings;
?>
<form autocomplete="off" id="form_detail" name="form_detail" method="post" action="###" onsubmit="return settings('fc.settings');">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<th><?php echo $L->get('system.settings.language'); ?></th>
		<td>
			<select name="language">
				<?php
				foreach ($L->available() as $locale)
				{
				?>
				<option value="<?php echo $locale; ?>"<?php if (isset($site['language']) ? $site['language'] == $locale : $locale == 'zh-cn') echo ' selected="selected"'; ?>><?php echo language::name($locale); ?></option>
				<?php
				}
				?>
			</select><br /><span><?php echo $L->get('system.settings.language_tip'); ?></span>
		</td>
	</tr>	
	<tr>
		<th><?php echo $L->get('system.settings.platform_name'); ?></th>
		<td><input class="text" type="text" name="platform_name" id="platform_name" value="<?php echo isset($site['platform_name']) ? $site['platform_name'] : ''; ?>" /></td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.domain'); ?></th>
		<td><input class="text" type="text" name="domain" id="domain" value="<?php echo isset($site['domain']) ? $site['domain'] : ''; ?>" /></td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.domainlock'); ?></th>
		<td>
			<input type="checkbox" class="checkbox" value="1" name="domain_lock" id="domain_lock"<?php if(isset($site['domain_lock']) && $site['domain_lock'])echo ' checked="checked"'; ?> /> <label for="domain_lock"><?php echo $L->get('system.settings.domainlock_tip'); ?></label>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.rewrite'); ?></th>
		<td>
			<input type="checkbox" class="checkbox" value="1" name="rewrite" id="rewrite"<?php if(isset($site['rewrite']) && $site['rewrite'])echo ' checked="checked"'; ?> /> <label for="rewrite"><?php echo $L->get('system.settings.rewrite_tip'); ?></label>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.email'); ?></th>
		<td>
			<input type="text" autocomplete="off" value="<?php echo isset($site['email']) ? $site['email'] : ''; ?>" class="text" name="email" /><br /><span><?php echo $L->get('system.settings.email_tip'); ?></span>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.emailserver'); ?></th>
		<td>
			<input type="text" autocomplete="off" value="" class="text" name="email_server" id="email_server" /><br /><span><?php echo $L->get('system.settings.emailserver_tip'); ?></span>
			<script type="text/javascript">$(function(){setTimeout(function(){$('#email_server').val('<?php echo isset($site['email_server']) ? $site['email_server'] : ''; ?>');},200)});</script>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('system.settings.emailpassword'); ?></th>
		<td>
			<input type="password" autocomplete="new-password" value="" class="text" name="email_password" id="email_password" /><br /><span><?php echo $L->get('system.settings.emailpassword_tip'); ?></span>
			<script type="text/javascript">$(function(){setTimeout(function(){$('#email_password').val('<?php echo isset($site['email_password']) ? $site['email_password'] : ''; ?>');},200)});</script>
		</td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('system.common.save'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('system.common.discard'); ?>" onclick="$$.confirm({text:$$.lang('system.common.discard_confirm'), ok:function(){top.naviShut('system/fc.settings');}, icon:'WAR'});" /></td></tr>
</table>
</form>
</body>
</html>
