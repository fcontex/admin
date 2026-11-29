<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('content.category.insert_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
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
		case 'fc.category.insert':
			$$.post('<?php echo $R->getCtrlUrl(); ?>?mode=' + mode, $('#form_detail').serialize(), function()
			{
				top.naviSwitcher('content/fc.category.insert', 'content/fc.category.select');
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

<form id="form_detail" name="form_detail" method="post" action="###" onsubmit="return category('fc.category.insert');">
<table class="table_form" width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<th><?php echo $L->get('content.category.name'); ?></th>
		<td><input class="text" type="text" name="cg_title" id="cg_title" /> <span><cite>*</cite> <?php echo $L->get('content.common.required'); ?></span></td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.category.type'); ?></th>
		<td>
			<input type="radio" class="checkbox" name="cg_type" id="cg_type_0" value="0" checked="checked" onclick="$('#cg_target_ui,#cg_url_ui').hide();" /> <label for="cg_type_0"><?php echo $L->get('content.category.type_normal'); ?></label> &nbsp; &nbsp; &nbsp; &nbsp;
			<input type="radio" class="checkbox" name="cg_type" id="cg_type_1" value="1" onclick="$('#cg_target_ui,#cg_url_ui').show();$('#cg_url').focus();" /> <label for="cg_type_1"><?php echo $L->get('content.category.type_link'); ?></label>
		</td>
	</tr>
	<tr id="cg_url_ui" style="display:none;">
		<th><?php echo $L->get('content.category.url'); ?></th>
		<td><input class="text" type="text" name="cg_url" id="cg_url" /></td>
	</tr>
	<tr id="cg_target_ui" style="display:none;">
		<th><?php echo $L->get('content.category.target'); ?></th>
		<td>
			<input type="radio" class="checkbox" name="cg_target" id="cg_target_0" value="_self" checked="checked" /> <label for="cg_target_0"><?php echo $L->get('content.category.target_self'); ?></label> &nbsp;
			<input type="radio" class="checkbox" name="cg_target" id="cg_target_1" value="_blank" /> <label for="cg_target_1"><?php echo $L->get('content.category.target_blank'); ?></label>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.category.parent'); ?></th>
		<td>
        <select name="cg_pid">
            <option value="0"><?php echo $L->get('content.category.parent_none'); ?></option>
            <?php
            foreach (DB::table('category')->field(array('cg_id', 'cg_title'))->where('cg_pid = ?', array(0))->order('cg_id', 'asc')->rows() as $rstG)
            {
            ?>
            <option value="<?php echo $rstG['cg_id']; ?>"><?php echo $rstG['cg_title']; ?></option>
            <?php
            }
            ?>
        </select>
		</td>
	</tr>
	<tr>
		<th><?php echo $L->get('content.category.desc'); ?></th>
		<td><textarea name="cg_desc" id="cg_desc" cols="45" rows="5"></textarea></td>
	</tr>
	<tr class="action"><th>&nbsp;</th><td><input type="submit" class="button" value="<?php echo $L->get('content.common.submit_insert'); ?>" /><input type="button" class="button cancle" value="<?php echo $L->get('content.common.cancel_insert'); ?>" onclick="$$.confirm({text:$$.lang('content.common.discard_confirm'), ok:function(){top.naviShut('content/fc.category.insert');}, icon:'WAR'});" /></td></tr>
</table>
</form>


</body>
</html>
