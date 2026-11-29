<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('message.comment.update_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','message'); ?>
<script type="text/javascript">
function comment(mode, args)
{
	switch (mode)
	{
		case 'fc.comment.update':
			$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, $('#form_detail').serialize() + '&args=' + args, function()
			{
				$$.redirect('<?php echo $R->getPageUrl('message/fc.comment.select'); ?>');
			});
			break;
		default:
			$$.alert({text:$$.lang('message.common.invalid', {arg:mode})});
			break;
	}
	
	return false;
}
</script>
</head>
<body>

<form id="form_detail" name="form_detail" method="post" action="###" onsubmit="return comment('fc.comment.update', <?php echo $args = intval($R->getParam(2)); ?>);">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<?php
	if (!is_numeric($args))
	{
	?>
	<tr>
		<th>&nbsp;</th>
		<td><?php echo $L->get('message.common.invalid', array('arg'=>$args)); ?></td>
	</tr>
	<?php
	}
	else
	{
		if ($rst = DB::table('comment')->field('*')->where('cm_id = ?', array($args))->row())
		{
	?>
	<tr>
		<th><?php echo $L->get('message.field.name'); ?></th>
		<td><input class="text" type="text" disabled="disabled" value="<?php echo $rst['cm_name']; ?>" /></td>
	</tr>
    <tr>
		<th><?php echo $L->get('message.field.email'); ?></th>
		<td>
        <input class="text" type="text" disabled="disabled" value="<?php echo $rst['cm_email']; ?>" />	 
		</td>
	</tr>
    <tr>
		<th><?php echo $L->get('message.field.url'); ?></th>
		<td>
			<input class="text" type="text" disabled="disabled" value="<?php echo $rst['cm_url']; ?>" />
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('message.field.ip'); ?></th>
		<td>
			<input class="text" type="text" disabled="disabled" value="<?php echo $rst['cm_ip']; ?>" /> <a href="http://www.baidu.com/s?wd=<?php echo $rst['cm_ip']; ?>" target="_blank" class="link">&nbsp;</a>
		</td>
	</tr>
    <tr>
		<th><?php echo $L->get('message.field.time'); ?></th>
		<td>
			<input class="text" type="text" disabled="disabled" value="<?php echo date('Y-m-d H:i:s', $rst['cm_time']); ?>" />
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('message.field.content'); ?></th>
		<td><textarea style="width:620px; height:140px;" name="cm_content"><?php echo $rst['cm_content']; ?></textarea></td>
	</tr>
	<tr>
		<th><?php echo $L->get('message.field.check'); ?></th>
		<td>
			<input type="checkbox" class="checkbox" name="cm_check" value="1" id="cm_check"<?php if ($rst['cm_check']) echo ' checked="checked"'; ?> /> <label for="cm_check"><?php echo $L->get('message.field.approved'); ?></label>
		</td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('message.common.submit_update'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('message.common.cancel_update'); ?>" onclick="$$.redirect('<?php echo $R->getPageUrl('message/fc.comment.select'); ?>');" /></td></tr>
	<?php
		}
	}
	?>
</table>
</form>

</body>
</html>
