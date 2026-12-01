<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('content.settings.site_info'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../../module/system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','content'); ?>
<script type="text/javascript">
function settings()
{
	$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=fc.settings', $('#form_detail').serialize());
	return false;
}
</script>
</head>
<body style="padding:0;">
<?php
$site = $A->loadConfig('content.settings');
$esc = function($key) use ($site)
{
	return htmlspecialchars(isset($site[$key]) ? $site[$key] : '', ENT_QUOTES, 'UTF-8');
};
?>
<div class="tabs">
	<div></div>
	<a href="<?php echo $R->getPageUrl('content/fc.settings'); ?>" class="C"><?php echo $L->get('content.settings.site_info'); ?></a>
	<a href="<?php echo $R->getPageUrl('content/fc.settings.theme'); ?>"><?php echo $L->get('content.theme.frontend_theme'); ?></a>
</div>
<div style="padding:10px;">
<form autocomplete="off" id="form_detail" name="form_detail" method="post" action="###" onsubmit="return settings();">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<th><?php echo $L->get('content.settings.html_title'); ?></th>
		<td><input class="text" type="text" name="html_title" id="html_title" value="<?php echo $esc('html_title'); ?>" /></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.settings.html_keywords'); ?></th>
		<td><textarea name="html_keywords" id="html_keywords"><?php echo $esc('html_keywords'); ?></textarea></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.settings.html_description'); ?></th>
		<td><textarea name="html_description" id="html_description"><?php echo $esc('html_description'); ?></textarea></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.settings.html_counter'); ?></th>
		<td><textarea name="html_counter" id="html_counter"><?php echo $esc('html_counter'); ?></textarea></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.settings.copyright'); ?></th>
		<td><textarea name="copyright" id="copyright"><?php echo $esc('copyright'); ?></textarea></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.settings.page_size'); ?></th>
		<td><input class="text" type="text" name="page_size" id="page_size" value="<?php echo $esc('page_size'); ?>" /><br /><span><?php echo $L->get('content.settings.page_size_tip'); ?></span></td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('system.common.save'); ?>" /></td></tr>
</table>
</form>
</div>
</body>
</html>
