<?php $p = FCApplication::errorPalette(); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Error 404 - <?php echo $L->get('system.notfound.title'); ?> - <?php echo SYSTEM_NAME.' '.SYSTEM_VERSION; ?></title>
</head>
<body style="text-align:center; padding-top:120px; font-family:Verdana,'Microsoft YaHei',sans-serif; background:<?php echo $p['bg']; ?>;">
	<strong style="font-size:24px; font-variant:small-caps; color:<?php echo $p['text']; ?>;">Error 404: Page Not Found.</strong>
	<p style="margin-top:20px;"><a href="<?php echo $R->getPageUrl('/'); ?>" style="color:<?php echo $p['accent']; ?>;"><?php echo $L->get('system.notfound.back'); ?></a></p>
</body>
</html>
