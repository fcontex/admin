<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('member.user.select_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','member'); ?>
<script type="text/javascript">
function user(mode, args)
{
	switch (mode)
	{
		case 'fc.user.delete':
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

<?php
$by   = trim($A->strGet('by'));
$key  = trim($A->strGet('key'));
$by   = in_array($by, array('us_username', 'us_name'), TRUE) ? $by : 'us_username';

$pager = FCApplication::sharedPageTurnner();
$Q = DB::table('user')->field('*')->where('1=1');
if ($key != '')
{
	$Q->where($by.' like ?', array('%'.$key.'%'));
}
$Q->order('us_id', 'asc');
$items = $Q->page($pager);
$n = 0;
?>
<form method="get" action="###" onsubmit="$$.redirect('<?php echo $R->getPageUrl(); ?>&'+$(this).serialize());return false;">
<div class="table_tools tools_bar">
            <select class="bnt"><option value=""><?php echo $L->get('member.common.batch'); ?></option>
           	  <option value="fc.user.delete"><?php echo $L->get('member.common.delete'); ?></option>
            </select> <input type="button" value="<?php echo $L->get('member.common.apply'); ?>" class="button" onclick="user($(this).parent().find('.bnt').val());" />
            
            <select name="by">
                <option value="us_username"<?php if ($by == 'us_username')echo ' selected="selected"'; ?>><?php echo $L->get('member.user.filter_username'); ?></option>
                <option value="us_name"<?php if ($by == 'us_name')echo ' selected="selected"'; ?>><?php echo $L->get('member.user.filter_name'); ?></option>
            </select>
            <input type="text" class="text" name="key" id="search_key" size="20" value="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" />
            <input type="submit" value="<?php echo $L->get('member.common.filter'); ?>" class="button" />
			<input type="button" value="<?php echo $L->get('member.common.reset'); ?>" class="button" onclick="$$.redirect('<?php echo $R->getPageUrl(); ?>');" />
</div>
</form>
<div class="table_scroll">
<table id="table_list" class="table_list" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr id="list_caption">
		<th width="4%"><input type="checkbox" class="checkbox" id="selectall" onchange="$('#table_list :checkbox:enabled[name=select]').prop('checked', !$(this).prop('checked')).click();" /></th>
		<th width="6%">#</th>
		<th width="16%"><?php echo $L->get('member.user.col_username'); ?></th>
		<th width="16%"><?php echo $L->get('member.user.col_group'); ?></th>
		<th width="20%"><?php echo $L->get('member.user.col_name'); ?></th>
		<th width="21%"><?php echo $L->get('member.user.col_email'); ?></th>
		<th width="17%"><?php echo $L->get('member.user.col_phone'); ?></th>
	</tr>
	<?php
	foreach ($items as $rst)
	{
	$rstg = DB::table('group')->field('gr_name')->where('gr_id = ?', array(intval($rst['us_group'])))->row();
	?>
	<tr>
		<td><input<?php if ($U->isSystemUser($rst['us_id']) && !$U->isSystemUser()) echo ' disabled="disabled"'; ?> type="checkbox" class="checkbox" name="select" id="select_<?php echo $rst['us_id']; ?>" value="<?php echo $rst['us_id']; ?>" onchange="var _this = $(this); _this.prop('checked') ? _this.parent().parent().addClass('S') : _this.parent().parent().removeClass('S');" /></td>
		<td><?php echo $rst['us_id']; ?></td>
		<td>
			<a href="<?php if ($U->isSystemUser($rst['us_id']) && !$U->isSystemUser()){ ?>#<?php } else { echo $R->getPageUrl('member/fc.user.update/'.$rst['us_id']); } ?>"><?php echo $rst['us_username']; ?></a>
			<div class="operate">
				<a class="update" href="<?php if ($U->isSystemUser($rst['us_id']) && !$U->isSystemUser()){ ?>#<?php } else { echo $R->getPageUrl('member/fc.user.update/'.$rst['us_id']); } ?>"><?php echo $L->get('member.common.edit'); ?></a><span>|</span>
				<?php
				if ($U->isSystemUser($rst['us_id']) && !$U->isSystemUser())
				{
				?>
				<a class="delete" href="javascript:void(0);" style="opacity:0.3; filter:alpha(opacity=30);"><?php echo $L->get('member.common.delete'); ?></a>
				<?php
				}
				else
				{
				?>
				<a class="delete" href="javascript:void(0);" onclick="user('fc.user.delete', <?php echo $rst['us_id']; ?>);"><?php echo $L->get('member.common.delete'); ?></a>
				<?php
				}
				?>
			</div>
        </td>
		<td><?php echo $rstg['gr_name']; ?></td>
		<td><?php echo $rst['us_name']; ?></td>
		<td><?php echo $rst['us_email']; ?></td>
		<td><?php echo $rst['us_phone']; ?>
        </td>
	</tr>
	<?php
		$n++;
	}
	if ($n == 0)
	{
	?>
	<tr>
		<td colspan="7" align="center"><?php echo $L->get('member.common.empty'); ?></td>
	</tr>
	<?php
	}
	?>
</table>
</div>

<div class="table_tools tools_bar">
	<div class="tools_left">
            <select class="bnt"><option value=""><?php echo $L->get('member.common.batch'); ?></option>
           	  <option value="fc.user.delete"><?php echo $L->get('member.common.delete'); ?></option>
            </select> <input type="button" value="<?php echo $L->get('member.common.apply'); ?>" class="button" onclick="user($(this).parent().find('select').val());" />
	</div>
	<div class="tools_right"><?php echo $pager->turnner; ?></div>
</div>

</body>
</html>
