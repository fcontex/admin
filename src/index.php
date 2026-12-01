<?php
/***
 * 名称：系统入口
 * Alan 2012.03.06
 * www.fcontex.com
*/
include 'module/startup.php';

if ($A->settings['domain_lock'] && $_SERVER['HTTP_HOST']!=$A->settings['domain'])
{
	header('HTTP/1.1 301 Moved Permanently');
	header("location: http://".$A->settings['domain'].$R->getPageUrl('*'));
}
else $R->dispatch();
?>