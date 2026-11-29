<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('system.logs.title'); ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN ?>style.css?v=<?php echo ASSET_VERSION; ?>" />
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system'); ?>
<script type="text/javascript" src="<?php echo URL_TOOLS; ?>datepicker/WdatePicker.js"></script>
<script type="text/javascript">
function logs(mode, args)
{
	switch (mode)
	{
		case 'fc.logs.delete':
			args = args || $$.selectval('#table_list :checked:enabled[name=select]');
			if (args == '')
			{
				$$.alert({text:$$.lang('system.logs.confirm_select')});
				return false;
			}
			$$.confirm({text:$$.lang('system.logs.confirm_delete', {ids:args}), ok:function()
			{
				$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, {args:args}, function(){$$.redirect();});
			}});
			break;
		default:
			$$.alert({text:$$.lang('system.logs.confirm_action')});
	}
	
	return false;
}

</script>
</head>
<body class="page_list">

<?php
$keyw = $A->strGet('keyw');
$user = $A->strGet('user');
$starttime = $A->strGet('starttime');
$stoptime  = $A->strGet('stoptime');
$pager = FCApplication::sharedPageTurnner();
$Q = DB::table('logs')->field('*')->where('1=1');
if ($keyw)
{
	$Q->where('lg_event like ?', array('%'.$keyw.'%'));
}
if ($starttime) $Q->where('lg_time >= ?', array(intval(strtotime($starttime))));
if ($stoptime) $Q->where('lg_time <= ?', array(intval(strtotime($stoptime) + 60*60*24)));
if ($user) $Q->where('lg_uid >= ?', array(intval($user)));
$Q->order('lg_id', 'desc');
$items = $Q->page($pager);
//无 system.logs.ip 权限时 IP 中间两段脱敏 并隐藏查询链接
$canViewIP = $U->hasRights('system.logs.ip');
?>
<form method="get" action="###" onsubmit="$$.redirect('<?php echo $R->getPageUrl(); ?>&'+$(this).serialize());return false;">
<div class="table_tools tools_bar">
        	<input type="hidden" name="mode" value="log" />
            <!--<select><option value="">批量操作</option>
            	<option value="fc.logs.delete">删除</option>
            </select>
            <input type="button" value="应用" class="button" onclick="logs($(this).parent().find('select').val());" />-->
			<input type="text" class="text" name="keyw" id="search_key" size="10" value="<?php echo htmlspecialchars($keyw, ENT_QUOTES, 'UTF-8'); ?>" />
            <select name="user"><option value=""><?php echo $L->get('system.logs.user'); ?></option>
            	<?php
                foreach (DB::table('user')->field(array('us_id', 'us_username'))->rows() as $rstu)
				{
				?>
                <option value="<?php echo $rstu['us_id']; ?>"<?php if ($user == $rstu['us_id'])echo ' selected="selected"'; ?>><?php echo $rstu['us_username']; ?></option>
                <?php
				}
				?>
            </select>
            <input name="starttime" type="text" class="text date" style="width:80px;" onClick="WdatePicker({skin:'<?php echo DATE_SKIN; ?>'})" value="<?php echo htmlspecialchars($starttime, ENT_QUOTES, 'UTF-8'); ?>" />-<input name="stoptime" type="text" class="text date" style="width:80px;" onClick="WdatePicker({skin:'<?php echo DATE_SKIN; ?>'})" value="<?php echo htmlspecialchars($stoptime, ENT_QUOTES, 'UTF-8'); ?>" />
            <input type="submit" value="<?php echo $L->get('system.logs.filter'); ?>" class="button" />
			<input type="button" value="<?php echo $L->get('system.logs.reset'); ?>" class="button" onclick="$$.redirect('<?php echo $R->getPageUrl(); ?>');" />
</div>
</form>
<div class="table_scroll">
<table id="table_list" class="table_list" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr id="list_caption">
		<th width="4%"><input type="checkbox" class="checkbox" id="selectall" onchange="$('#table_list :checkbox:enabled[name=select]').prop('checked', !$(this).prop('checked')).click();" /></th>
		<th width="5%">#</th>
		<th width="26%"><?php echo $L->get('system.logs.event'); ?></th>
		<th width="18%"><?php echo $L->get('system.logs.user'); ?></th>
		<th colspan="2"><?php echo $L->get('system.logs.ip'); ?></th>
		<th width="17%"><?php echo $L->get('system.logs.time'); ?></th>
	</tr>
	<?php
	$hasRow = FALSE;
	foreach ($items as $rst)
	{
	$hasRow = TRUE;
	$rstu = DB::table('user')->field(array('us_name', 'us_username'))->where('us_id = ?', array(intval($rst['lg_uid'])))->row();
	if (!is_array($rstu)) $rstu = array('us_name' => '', 'us_username' => '');
	?>
	<tr>
		<td><input type="checkbox" class="checkbox" name="select" id="select_<?php echo $rst['lg_id']; ?>" value="<?php echo $rst['lg_id']; ?>" onchange="var _this = $(this); _this.prop('checked') ? _this.parent().parent().addClass('S') : _this.parent().parent().removeClass('S');" /></td>
		<td><?php echo $rst['lg_id']; ?></td>
		<td>
			<?php echo $rst['lg_event']; ?>
			<div class="operate"><a href="#" class="delete" onclick="logs('fc.logs.delete', <?php echo $rst['lg_id']; ?>); return false;"><?php echo $L->get('system.logs.delete'); ?></a></div>        </td>
		<td><?php
		$logUserName = $rstu['us_name'] != '' ? $rstu['us_name'] : $rstu['us_username'];
		echo $logUserName != '' ? $logUserName : '-';
		?></td>
		<td colspan="2"><?php
		echo htmlspecialchars($canViewIP ? $rst['lg_ip'] : $A->maskIP($rst['lg_ip']), ENT_QUOTES, 'UTF-8');
		if ($canViewIP)
		{
		?> <a href="http://www.baidu.com/s?wd=<?php echo urlencode($rst['lg_ip']); ?>" target="_blank" class="link">&nbsp;</a><?php
		}
		?></td>
		<td><?php echo $A->transDate($rst['lg_time']); ?></td>
	</tr>
	<?php
	}
	if (!$hasRow)
	{
	?>
   <tr>
		<td colspan="7" align="center"><?php echo $L->get('system.logs.empty'); ?></td>
	</tr>
    <?php
	}
	?>
</table>
</div>

<div class="table_tools tools_bar">
	<div class="tools_left">
            <select><option value=""><?php echo $L->get('system.logs.batch'); ?></option>
            	<option value="fc.logs.delete"><?php echo $L->get('system.logs.delete'); ?></option>
            </select>
			<input type="button" value="<?php echo $L->get('system.logs.apply'); ?>" class="button" onclick="logs($(this).parent().find('select').val());" />
			<input type="button" value="<?php echo $L->get('system.logs.clear_all'); ?>" class="button" onclick="logs('fc.logs.delete', '*');" />
	</div>
	<div class="tools_right"><?php echo $pager->turnner; ?></div>
</div>

</body>
</html>
