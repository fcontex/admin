<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('content.navigate.select_title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<meta name="robots" content="nofollow">
<?php if (0) { ?><link rel="stylesheet" type="text/css" href="../../system/skins/default/style.css" /><?php }else{ ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" /><?php } ?>
<link rel="stylesheet" type="text/css" href="<?php echo URL_MODULE; ?>template/images/style.css?v=<?php echo filemtime(PATH_MODULE.'template/images/style.css'); ?>" />
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>jquery.ui.min.js"></script>
<script type="text/javascript" src="<?php echo URL_SCRIPTS; ?>lib.system.js?v=<?php echo ASSET_VERSION; ?>"></script>
<?php echo $L->js('system','content'); ?>
<script type="text/javascript">
function content(mode, args, args1)
{
	switch (mode)
	{
		case 'fc.navigate.delete':
			$$.confirm({text:$$.lang('content.navigate.delete_confirm'), ok:function()
			{
				$$.post('<?php echo $ctrlurl = $R->getCtrlUrl(); ?>?mode=' + mode, {args:args}, function(){$$.redirect();});
			}});
			return false;
			break;
		case 'fc.navigate.insert':
			$$.post('<?php echo $ctrlurl; ?>?mode=' + mode, $('#form_navi_add').serialize(), function()
			{
				$$.redirect();
			});
			break;
		case 'fc.navigate.check':
			$$.post('<?php echo $ctrlurl; ?>?mode=' + mode, {args:args, check:args1});
			break;
		case 'fc.navigate.target':
			$$.post('<?php echo $ctrlurl; ?>?mode=' + mode, {args:args, target:args1});
			break;
		case 'fc.navigate.update':
			$$.post('<?php echo $ctrlurl; ?>?mode=' + mode, $('#form_navi').serialize());
			break;
		default:
			$$.alert({text:$$.lang('content.common.action')});
	}
	
	return false;
}

$(function()
{
	$('#addNavi input[name=nv_type]').click(function()
	{
		var index = $('#addNavi input[name=nv_type]').index($(this));
		$('#div_type p').hide();
		$('#div_type p').eq(index).show(300);
	});
});
</script>
</head>
<body>
    
    <ul class="navigate">
    <form id="form_navi">
    <?php
	$i = 1;
	foreach (DB::table('navigate')->order('nv_order', 'asc')->order('nv_id', 'asc')->rows() as $rst)
	{
	?>
	<li>
	<input type="hidden" name="ids[]" value="<?php echo $rst['nv_id']; ?>" />
	<?php echo $L->get('content.navigate.order'); ?><input type="text" value="<?php echo $rst['nv_order']; ?>" class="text" name="nv_order[]" style="width:30px;" />&nbsp;&nbsp;&nbsp;
	<?php echo $L->get('content.navigate.title'); ?><input type="text" value="<?php echo $rst['nv_title']; ?>" class="text" name="nv_title[]" style="width:100px;" />&nbsp;&nbsp;&nbsp;
	<?php echo $L->get('content.navigate.url'); ?><input type="text" value="<?php echo $rst['nv_url']; ?>" class="text" name="nv_url[]" style="width:400px;" />
	<span>
		<input type="checkbox" name="target" value="1" class="checkbox"<?php if ($rst['nv_target'])echo ' checked="checked"'; ?> onclick="content('fc.navigate.target', '<?php echo $rst['nv_id']; ?>', this.checked ? 1 : 0);" /><?php echo $L->get('content.navigate.target_new'); ?>&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="checkbox" name="check" value="1" class="checkbox"<?php if ($rst['nv_check'])echo ' checked="checked"'; ?> onclick="content('fc.navigate.check', '<?php echo $rst['nv_id']; ?>', this.checked ? 1 : 0);" /><?php echo $L->get('content.navigate.enable'); ?>&nbsp;&nbsp;&nbsp;&nbsp;
		<a href="" onclick="content('fc.navigate.delete', '<?php echo $rst['nv_id']; ?>'); return false;"><?php echo $L->get('content.navigate.delete'); ?></a>&nbsp;&nbsp;&nbsp;&nbsp;
	</span>
	</li>
    <?php
		$i++;
	}
	if ($i == 1)
	{
		echo '<li>'.$L->get('content.navigate.empty').'</li>';
	}
	else
	{
	?>
    <li>
    	<input type="button" value="<?php echo $L->get('content.navigate.save'); ?>" class="button" onclick="content('fc.navigate.update');" />
    	<input type="button" value="<?php echo $L->get('content.navigate.add'); ?>" class="button cancle" onclick="if($('#addNavi').css('display') == 'none'){$('#addNavi').stop(true, false).slideDown(300, function(){$('#addButton').focus();});}else{$('#addNavi').stop(true, false).slideUp(300);}" />
    </li>
    <?php
	}
	?>
    </form>
    <li id="addNavi"<?php if ($i > 1)echo ' style="display:none;"'; ?>><b><?php echo $L->get('content.navigate.add_new'); ?></b>
    	<div class="content">
        <form id="form_navi_add" onsubmit="content('fc.navigate.insert');">
        	
        	<p><?php echo $L->get('content.navigate.title'); ?><input type="text" name="nv_title" id="nv_title" value="" class="text" /></p>
            <p><?php echo $L->get('content.navigate.type'); ?><input type="radio" value="1" class="checkbox" checked="checked" id="navi_brauch" name="nv_type" /> <label for="navi_brauch"><?php echo $L->get('content.navigate.type_custom'); ?></label>&nbsp;&nbsp;
            <input type="radio" value="2" class="checkbox" id="navi_category" name="nv_type" /> <label for="navi_category"><?php echo $L->get('content.navigate.type_category'); ?></label>&nbsp;&nbsp;
            <input type="radio" value="3" class="checkbox" id="navi_page" name="nv_type" /> <label for="navi_page"><?php echo $L->get('content.navigate.type_page'); ?></label></p>
            <div id="div_type">
            <p id="navi_brauch">
            	<?php echo $L->get('content.navigate.url'); ?><input type="text" value="http://" name="nv_url" id="nv_url" class="text" style="width:400px;" /> <cite> <?php echo $L->get('content.navigate.url_tip'); ?></cite>
            </p>
            <p id="navi_category" style="display:none;">
            	<?php echo $L->get('content.navigate.category'); ?>
                <select name="nv_category">
				<?php
				foreach (DB::table('category')->field(array('cg_id', 'cg_title'))->where('cg_pid=?', array(0))->order('cg_order', 'asc')->order('cg_id', 'asc')->rows() as $rstP)
				{
				?>
				<option value="<?php echo $rstP['cg_id']; ?>"><?php echo $rstP['cg_title']; ?></option>
				<?php
					foreach (DB::table('category')->field(array('cg_id', 'cg_title'))->where('cg_pid=?', array($rstP['cg_id']))->order('cg_order', 'asc')->order('cg_id', 'asc')->rows() as $rstC)
					{
				?>
					<option value="<?php echo $rstC['cg_id']; ?>">&nbsp; <?php echo $rstC['cg_title']; ?></option>
				<?php
					}
				}
				?>
                </select>
            </p>
            <p id="navi_page" style="display:none;">
            	<?php echo $L->get('content.navigate.page'); ?>
                <select name="nv_page">
                <?php
                foreach (DB::table('content')->field(array('ct_id', 'ct_title'))->where('ct_type=?', array(CONTENT_PAGE))->order('ct_id', 'desc')->rows() as $rstpage){
				?>
                	<option value="<?php echo $rstpage['ct_id']; ?>"><?php echo $rstpage['ct_title']; ?></option>
                <?php
				}
				?>
                </select>
            </p>
            </div>
            <p>
            	<input type="checkbox" class="checkbox" id="nv_target" name="nv_target" checked="checked" value="1" /> <label for="nv_target"><?php echo $L->get('content.navigate.target_new'); ?></label>&nbsp;&nbsp;&nbsp;&nbsp;
            	<input type="checkbox" value="1" name="nv_check" class="checkbox" id="nv_check" checked="checked" /> <label for="nv_check"><?php echo $L->get('content.navigate.enable'); ?></label>
			</p>
			<br />
			<input type="button" id="addButton" value="<?php echo $L->get('content.navigate.confirm'); ?>" class="button" onclick="content('fc.navigate.insert');" />
			<input type="button" value="<?php echo $L->get('content.navigate.discard'); ?>" class="button cancle" onclick="$('#form_navi input.cancle').click();" />
        </form>
        </div>
    </li>
    </ul>

</body>
</html>
