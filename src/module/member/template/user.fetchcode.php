<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo $L->get('member.fetchcode.title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" />
<script src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js" type="text/javascript"></script>
<script src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>" type="text/javascript"></script>
<?php echo $L->js('system', 'member'); ?>
<script type="text/javascript">
function fetchCode()
{
	$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=fc.user.fetchcode', $('#form_fetchCode').serialize(), function()
	{
		window.top.$$.dialogs.close(window.top.fetchCodeLayer);
	});
}
</script>
</style>
</head>
<body>
<div class="login_box">
	<h1><?php echo $L->get('member.fetchcode.title'); ?></h1>
    <form onsubmit="fetchCode(); return false;" id="form_fetchCode">
    <table width="100%" border="0" class="table_form">
        <tr>
          <td class="login_user"><span><?php echo $L->get('member.fetchcode.account'); ?></span><input type="text" class="text" name="username" id="username" autocomplete="off" onkeydown="if (this.value == '') $('.login_user span').show(); else $('.login_user span').hide();" onkeyup="if (this.value == '') $('.login_user span').show(); else $('.login_user span').hide();" /></td>
        </tr>
        <tr>
          <td class="login_pass"><span><?php echo $L->get('member.fetchcode.email'); ?></span><input type="text" class="text" name="email" id="email" autocomplete="off" onkeydown="if (this.value == '') $('.login_pass span').show(); else $('.login_pass span').hide();" onkeyup="if (this.value == '') $('.login_pass span').show(); else $('.login_pass span').hide();" /></td>
        </tr>
        <tr>
          <td><div id="loginMessage"></div><input type="submit" class="button" value="<?php echo $L->get('member.fetchcode.submit'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('member.fetchcode.cancel'); ?>" onclick="window.top.$$.dialogs.close(window.top.fetchCodeLayer);" /></td>
        </tr>
    </table>
    </form>
    <div class="login_right">
    	<span><?php echo $L->get('member.fetchcode.no_email'); ?></span>
        <a class="button yellow" href="mailto:<?php echo $A->site['site_email']; ?>" onfocus="this.blur();"><?php echo $A->site['site_email']; ?></a>
    </div>
    <div class="clear"></div>
</div>
<script type="text/javascript">$('.table_form span').click(function(){$(this).parent().find('input').focus();});</script>
</body>
</html>
