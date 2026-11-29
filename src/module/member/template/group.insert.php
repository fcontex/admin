<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('member.group.insert_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','member'); ?>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>jquery.ui.min.js"></script>
<script type="text/javascript">
function group(mode, args)
{
	switch (mode)
	{
		case 'fc.group.insert':
			$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, $('#form_detail').serialize(), function()
			{
				top.naviSwitcher('member/fc.group.insert', 'member/fc.group.select');
			});
			break;
		default:
			$$.alert({text:$$.lang('member.common.invalid', {arg:mode})});
			break;
	}
	
	return false;
}
</script>
</head>
<body>

<form id="form_detail" name="form_detail" method="post" action="###" onsubmit="return group('fc.group.insert');">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<th><?php echo $L->get('member.group.name'); ?></th>
		<td><input class="text" type="text" name="gr_name" id="gr_name" /> <span><cite>*</cite> <?php echo $L->get('member.common.required'); ?></span></td>
	</tr>
	<tr>
		<th><?php echo $L->get('member.group.desc'); ?></th>
		<td><textarea name="gr_desc" id="gr_desc" cols="45" rows="5"></textarea></td>
	</tr>
	<tr>
		<th><?php echo $L->get('member.group.rights'); ?></th>
		<td>
			<?php
			$modules = $A->loadConfig('system.modules');
			foreach ($modules as $name => $module)
			{
				//跳过未声明权限的模块
				if (!isset($module['rights']) || empty($module['rights']))
				{
					continue;
				}
			?>
			<table id="rights_<?php echo $name; ?>" class="rights" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<th colspan="3"><span><a href="javascript:void(0);" onclick="var items = $('#rights_<?php echo $name; ?>').find(':checkbox'); items.prop('checked', !items.prop('checked'));" onmouseover="$('#rights_<?php echo $name; ?>').addClass('H');" onmouseout="$('#rights_<?php echo $name; ?>').removeClass('H');"><?php echo $L->get('member.common.select_all'); ?></a></span><?php echo $L->moduleName($name, $module['name']); ?></th>
				</tr>
				<?php
				$rightsItems = array();
				foreach ($module['rights'] as $rk => $rv)
				{
					$rightsItems[] = array('key' => $rk, 'value' => $rv);
				}
				$rightsCount = count($rightsItems);
				for ($i = 0; $i < $rightsCount; $i += 3)
				{
				?>
				<tr>
					<?php if (isset($rightsItems[$i])) { $rights = $rightsItems[$i]; ?>
					<td width="120"><input class="checkbox" type="checkbox" name="gr_rights[]" id="<?php echo $rights['key']; ?>" value="<?php echo $rights['key']; ?>" /><label for="<?php echo $rights['key']; ?>"><?php echo $L->rightLabel($name, $rights['key'], $rights['value']); ?></label></td>
					<?php } else { echo '<td width="120">&nbsp;</td>'; } ?>
					
					<?php if (isset($rightsItems[$i+1])) { $rights = $rightsItems[$i+1]; ?>
					<td width="120"><input class="checkbox" type="checkbox" name="gr_rights[]" id="<?php echo $rights['key']; ?>" value="<?php echo $rights['key']; ?>" /><label for="<?php echo $rights['key']; ?>"><?php echo $L->rightLabel($name, $rights['key'], $rights['value']); ?></label></td>
					<?php } else { echo '<td width="120">&nbsp;</td>'; } ?>
					
					<?php if (isset($rightsItems[$i+2])) { $rights = $rightsItems[$i+2]; ?>
					<td><input class="checkbox" type="checkbox" name="gr_rights[]" id="<?php echo $rights['key']; ?>" value="<?php echo $rights['key']; ?>" /><label for="<?php echo $rights['key']; ?>"><?php echo $L->rightLabel($name, $rights['key'], $rights['value']); ?></label></td>
					<?php } else { echo '<td>&nbsp;</td>'; } ?>
				</tr>
				<?php
				}//for
				?>
			</table>
			<?php
			}//foreach
			?>
		</td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('member.common.submit_insert'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('member.common.cancel_insert'); ?>" onclick="$$.confirm({text:$$.lang('member.common.discard_confirm'), ok:function(){top.naviShut('member/fc.group.insert');}, icon:'WAR'});" /></td></tr>
</table>
</form>

</body>
</html>
