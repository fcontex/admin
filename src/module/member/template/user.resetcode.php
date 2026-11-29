<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('member.resetcode.title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>jquery.ui.min.js"></script>
<script src="<?php echo URL_SCRIPTS; ?>jquery.md5.js" type="text/javascript"></script>
<?php echo $L->js('system', 'member'); ?>
<script type="text/javascript">
function resetcode(mode, args)
{
	var password_1_ = $('#password_1_');
	if (password_1_.val() != '')
	{
		$('#password_1').val($.md5(password_1_.val()));
	}
	var password_2_ = $('#password_2_');
	if (password_2_.val() != '')
	{
		$('#password_2').val($.md5(password_2_.val()));
	}
	$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=fc.user.resetcode', $('#form_detail').serialize(), function()
	{
		$$.redirect('<?php echo $R->getPageUrl('system'); ?>');
	});
	
	return false;
}
</script>
<style type="text/css">
html, body{height:100%;}
</style>
</head>
<body>

<form id="form_detail" name="form_detail" method="post" action="###" onsubmit="return resetcode();">
<input type="hidden" name="code" value="<?php echo $A->strGet('code'); ?>" />
<table class="table_form" width="520" border="0" cellspacing="0" cellpadding="0" style="position:absolute; top:50%; margin-top:-160px; left:50%; margin-left:-260px;">
	<tr>
		<th><?php echo $L->get('member.resetcode.username'); ?></th>
		<td><input class="text" type="text" name="username" id="username" style="width:300px;" /><span> <cite>*</cite> <br /><?php echo $L->get('member.resetcode.username_tip'); ?></span></td>
	</tr>
	<tr>
		<th><?php echo $L->get('member.resetcode.new_password'); ?></th>
		<td>
			<input class="text" type="password" id="password_1_" style="width:300px;" />
			<input type="hidden" name="password_1" id="password_1" /> <span><cite>*</cite></span>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('member.resetcode.confirm_password'); ?></th>
		<td>
			<input class="text" type="password" id="password_2_" style="width:300px;" />
			<input type="hidden" name="password_2" id="password_2" /> <span><cite>*</cite></span>
		</td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('member.resetcode.submit'); ?>" /><a href="<?php echo $R->getPageUrl('system'); ?>" target="_blank"><?php echo $L->get('member.resetcode.home'); ?></a></td></tr>
</table>
</form>

</body>
</html>
