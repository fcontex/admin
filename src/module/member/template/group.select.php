<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('member.group.select_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','member'); ?>
<script type="text/javascript">
function group (mode, args)
{
	switch (mode)
	{
		case 'fc.group.delete':
			args = args || $$.selectval('#table_list :checked:enabled[name=select]');
			if (args == '')
			{
				$$.alert({text:$$.lang('member.common.select')});
				return false;
			}
			$$.confirm({text:$$.lang('member.common.delete_confirm', {ids:args}), ok:function()
			{
				$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, {args:args}, function(){$$.redirect();});
			}});
			break;
		default:
			$$.alert({text:$$.lang('member.common.action')});
	}
	
	return false;
}

</script>
</head>
<body class="page_list">

<div class="table_scroll">
<table id="table_list" class="table_list" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr id="list_caption">
		<th width="4%"><input type="checkbox" class="checkbox" id="selectall" onchange="$('#table_list :checkbox:enabled[name=select]').prop('checked', !$(this).prop('checked')).click();" /></th>
		<th width="6%">#</th>
		<th width="32%"><?php echo $L->get('member.group.col_group'); ?></th>
		<th width="41%"><?php echo $L->get('member.group.col_desc'); ?></th>
	</tr>
	<?php
	$items = DB::table('group')->field('*')->order('gr_id', 'asc')->rows();
	$n = 0;
	foreach ($items as $rst)
	{
	?>
	<tr>
		<td><input type="checkbox" class="checkbox" name="select" id="select_<?php echo $rst['gr_id']; ?>" value="<?php echo $rst['gr_id']; ?>" onchange="var _this = $(this); _this.prop('checked') ? _this.parent().parent().addClass('S') : _this.parent().parent().removeClass('S');" /></td>
		<td><?php echo $rst['gr_id']; ?></td>
		<td>
			<a class="update" href="<?php echo $url=$R->getPageUrl('member/fc.group.update/'.$rst['gr_id']); ?>"><?php echo $rst['gr_name']; ?></a>
			<div class="operate"><a class="update" href="<?php echo $url; ?>"><?php echo $L->get('member.common.edit'); ?></a><span>|</span><a class="delete" href="javascript:void(0);" onclick="group('fc.group.delete', <?php echo $rst['gr_id']; ?>);"><?php echo $L->get('member.common.delete'); ?></a></div>
        </td>
		<td><?php echo $rst['gr_desc']; ?></td>
	</tr>
	<?php
		$n++;
	}
	if ($n == 0)
	{
	?>
	<tr>
		<td colspan="4" align="center"><?php echo $L->get('member.common.empty'); ?></td>
	</tr>
	<?php
	}
	?>
</table>
</div>

<table class="table_tools" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<th>
			<select><option value=""><?php echo $L->get('member.common.batch'); ?></option>
			<option value="fc.group.delete"><?php echo $L->get('member.common.delete'); ?></option>
			</select> <input type="button" value="<?php echo $L->get('member.common.apply'); ?>" class="button" onclick="group($(this).parent().find('select').val());" />
		</th>
		<td align="right"></td>
	</tr>
</table>


</body>
</html>
