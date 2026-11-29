<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('content.category.update_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','content'); ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>jquery.ui.min.js"></script>
<script type="text/javascript">
function category(mode, args)
{
	switch (mode)
	{
		case 'fc.category.update':
			$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, $('#form_detail').serialize() + '&args=' + args, function()
			{
				$$.redirect('<?php echo $R->getPageUrl('content/fc.category.select'); ?>');
			});
			break;
		default:
			$$.alert({text:$$.lang('content.common.invalid', {arg:mode})});
			break;
	}
	
	return false;
}
</script>
</head>
<body>

<form id="form_detail" name="form_detail" method="post" action="###" onsubmit="return category('fc.category.update', <?php echo $args = intval($R->getParam(2)); ?>);">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<?php
	if (!is_numeric($args))
	{
	?>
	<tr>
		<th>&nbsp;</th>
		<td><?php echo $L->get('content.common.invalid', array('arg'=>$args)); ?></td>
	</tr>
	<?php
	}
	else
	{
		if ($rst = DB::table('category')->where('cg_id = ?', array($args))->row())
		{
	?>
	<tr>
		<tr>
		<th><?php echo $L->get('content.category.name'); ?></th>
		<td><input class="text" type="text" name="cg_title" id="cg_title" value="<?php echo $rst['cg_title']; ?>" /> <span><cite>*</cite> <?php echo $L->get('content.common.required'); ?></span></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.category.type'); ?></th>
		<td>
			<input type="radio" class="checkbox" name="cg_type" id="cg_type_0" value="0" checked="checked" onclick="$('#cg_target_ui,#cg_url_ui').hide();" /> <label for="cg_type_0"><?php echo $L->get('content.category.type_normal'); ?></label> &nbsp; &nbsp; &nbsp; &nbsp;
			<input type="radio" class="checkbox" name="cg_type" id="cg_type_1" value="1"<?php if ($rst['cg_type']=='1') echo ' checked="checked"'; ?> onclick="$('#cg_target_ui,#cg_url_ui').show();$('#cg_url').focus();" /> <label for="cg_type_1"><?php echo $L->get('content.category.type_link'); ?></label>
		</td>
	</tr>
	<tr id="cg_url_ui"<?php if ($rst['cg_type']=='0') echo ' style="display:none;"'; ?>>
		<th><?php echo $L->get('content.category.url'); ?></th>
		<td><input class="text" type="text" name="cg_url" id="cg_url" value="<?php echo $rst['cg_url']; ?>" /></td>
	</tr>
	<tr id="cg_target_ui"<?php if ($rst['cg_type']=='0') echo ' style="display:none;"'; ?>>
		<th><?php echo $L->get('content.category.target'); ?></th>
		<td>
			<input type="radio" class="checkbox" name="cg_target" id="cg_target_0" value="_self" checked="checked" /> <label for="cg_target_0"><?php echo $L->get('content.category.target_self'); ?></label> &nbsp;
			<input type="radio" class="checkbox" name="cg_target" id="cg_target_1" value="_blank"<?php if ($rst['cg_target']=='_blank') echo ' checked="checked"'; ?> /> <label for="cg_target_1"><?php echo $L->get('content.category.target_blank'); ?></label>
		</td>
	</tr>
    <tr>
		<th><?php echo $L->get('content.category.parent'); ?></th>
		<td>
		<?php
		if (DB::table('category')->field('cg_id')->where('cg_pid = ?', array($args))->row())
		{
		?>
		<span><?php echo $L->get('content.category.has_children_tip'); ?></span><input name="cg_pid" type="hidden" value="<?php echo $rst['cg_pid']; ?>" />
		<?php
		}
		else
		{
		?>
        <select name="cg_pid">
            <option value="0"><?php echo $L->get('content.category.parent_none'); ?></option>
            <?php
			foreach (DB::table('category')->field(array('cg_id', 'cg_title'))->where('cg_pid = 0 and cg_id <> ?', array($args))->order('cg_id', 'asc')->rows() as $rstG)
			{
			?>
            <option value="<?php echo $rstG['cg_id']; ?>"<?php if($rstG['cg_id']==$rst['cg_pid'])echo ' selected="selected"'; ?>><?php echo $rstG['cg_title']; ?></option>
            <?php
            }
            ?>
        </select>
		<?php
		}
		?>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.category.desc'); ?></th>
		<td><textarea name="cg_desc" id="cg_desc" cols="45" rows="5"><?php echo $rst['cg_desc']; ?></textarea></td>
	</tr>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('content.common.submit_update'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('content.common.cancel_update'); ?>" onclick="$$.redirect('<?php echo $R->getPageUrl('content/fc.category.select'); ?>');" /></td></tr>
	<?php
		}
	}
	?>
</table>
</form>


</body>
</html>
