<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $L->get('system.error.title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo URL_SKIN; ?>style.css?v=<?php echo ASSET_VERSION; ?>" />
</head>
<body>
	<div class="page_error"><?php if ($tips == ''){ ?><?php echo $L->get('system.common.no_rights'); } else { echo '#'.$tips.'#'.$L->get('system.common.no_rights'); } ?> <a href="#" onclick="location.reload(); return false;"><?php echo $L->get('system.error.refresh'); ?></a></div>
</body>
</html>
