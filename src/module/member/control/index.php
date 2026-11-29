<?php
/***
 * 名称：用户模块动作处理程序
 * Alan 2012.06
 * www.fcontex.com
*/

include '../../startup.php';

switch ($mode = $A->strGet('mode'))
{
	////前端请求////
		
	////后端请求////
	case 'fc.group.insert':
		$U->checkRights('user.group.insert', TRUE);
		
		$gr_name = trim($A->strPost('gr_name'));
		if ( $gr_name == '' )
		{
			echo 'ERR|'.$L->get('member.err.group_name').'|gr_name';
		}
		else
		{
			if (is_array($rights = $A->strPost('gr_rights')))
			{
				$rights = implode(',', $rights);
			}
			
			$insertarr = array
			(
				'gr_name'	=> $gr_name,
				'gr_desc'	=> $A->strPost('gr_desc'),
				'gr_rights' => $rights,
				'gr_time'	=> time()
			);
			$insertid = $D->insert('group', $insertarr);
			
			$A->logInsert('添加了用户组 #'.$insertid);
			echo 'YES';
		}
		break;
		
	case 'fc.group.update':
		$U->checkRights('user.group.update');
		
		$gr_name = trim($A->strPost('gr_name'));
		
		$args = $A->strPost('args');
		if (!is_numeric($args))
		{
			echo 'ERR|'.$L->get('member.err.bad_param', array('arg'=>$args));
		}
		elseif ( $gr_name == '' )
		{
			echo 'ERR|'.$L->get('member.err.group_name').'|gr_name';
		}
		else
		{
			$rights = '';
			if (is_array($rights = $A->strPost('gr_rights')))
			{
				$rights = implode(',', $rights);
			}
		
			$updatearr = array
			(
				'gr_name'	=> $gr_name,
				'gr_desc'	=> $A->strPost('gr_desc'),
				'gr_rights'	=> $rights
			);
			$D->update('group', $updatearr, array('gr_id' => $args));
			
			$A->logInsert('编辑了用户组 #'.$args);
			echo 'YES';
		}
		break;
		
	case 'fc.group.delete':
		$U->checkRights('user.group.delete', TRUE);
		
		$args = $A->strPost('args');
		if (!preg_match('/^[0-9]+?(,[0-9]+?)*$/', $args))
		{
			echo 'ERR|'.$L->get('member.err.unselected');
		}
		else
		{			
			$D->delete('group', 'gr_id in('.$args.')');
			
			$A->logInsert('删除了用户组 #'.$args);
			echo 'YES';
		}
		break;
		
	case 'fc.user.insert':
		$U->checkRights('user.insert', TRUE);
		
		$us_group = intval($A->strPost('us_group'));
		$us_username = trim($A->strPost('us_username'));
		$us_password = trim($A->strPost('us_password'));
		$us_password2 = trim($A->strPost('us_password2'));
		$us_name = trim($A->strPost('us_name'));
		if ( $us_group == 0 )
		{
			echo 'ERR|'.$L->get('member.err.select_group').'|us_group';
		}
		elseif ( $us_username == '' )
		{
			echo 'ERR|'.$L->get('member.err.account').'|us_username';
		}
		elseif ( $us_password == '' )
		{
			echo 'ERR|'.$L->get('member.err.password').'|us_password_';
		}
		elseif ( $us_password != $us_password2 )
		{
			echo 'ERR|'.$L->get('member.err.password_mismatch').'|us_password2_';
		}
		elseif ( $us_group == '0' )
		{
			echo 'ERR|'.$L->get('member.err.select_group').'|us_group';
		}
		elseif ( $us_name == '' )
		{
			echo 'ERR|'.$L->get('member.err.name').'|us_name';
		}
		else
		{
			$insertarr = array
			(
				'us_group'		=> $us_group,
				'us_username'	=> $us_username,
				'us_password'	=> password::hash($us_password),
				'us_name'		=> $us_name,
				'us_email'		=> $A->strPost('us_email'),
				'us_phone'		=> $A->strPost('us_phone'),
				'us_address'	=> $A->strPost('us_address'),
				'us_face'		=> $A->strPost('us_face'),
				'us_time'		=> time()
			);
			$insertid = $D->insert('user', $insertarr);
			
			$A->logInsert('添加了用户 #'.$insertid);
			echo 'YES';
		}
		break;
		
	case 'fc.user.update':
		$args = $A->strPost('args');
		$uid = isset($_SESSION['userInfo']['us_id']) ? $_SESSION['userInfo']['us_id'] : 0;
		$hasRights = $U->hasRights('user.update');
		if (!$hasRights && $uid != $args)
		{
			exit('ERR|'.$L->get('system.common.no_rights'));
		}
		
		$us_group = trim($A->strPost('us_group'));
		$us_username = trim($A->strPost('us_username'));
		$us_password = trim($A->strPost('us_password'));
		$us_password2 = trim($A->strPost('us_password2'));
		$us_name = trim($A->strPost('us_name'));
		
		if ($us_group == 0 && $hasRights)
		{
			echo 'ERR|'.$L->get('member.err.select_group').'|us_group';
		}
		elseif ($us_username == '' && $hasRights)
		{
			echo 'ERR|'.$L->get('member.err.account').'|us_username';
		}
		elseif ($us_password != '' && $us_password != $us_password2)
		{
			echo 'ERR|'.$L->get('member.err.password_mismatch').'|us_password2_';
		}
		elseif ($us_name == '')
		{
			echo 'ERR|'.$L->get('member.err.name').'|us_name';
		}
		elseif ($U->isSystemUser($args) && !$U->isSystemUser())
		{
			echo 'ERR|'.$L->get('member.err.edit_denied');
		}
		else
		{
			$us_lang = language::normalize($A->strPost('us_lang'));
			if ($us_lang != '' && !in_array($us_lang, $L->available())) $us_lang = '';

			$updatearr = array
			(
				'us_name'		=> $us_name,
				'us_email'		=> trim($A->strPost('us_email')),
				'us_phone'		=> trim($A->strPost('us_phone')),
				'us_address'	=> $A->strPost('us_address'),
				'us_desc'		=> trim($A->strPost('us_desc')),
				'us_face'		=> $A->strPost('us_face'),
				'us_lang'		=> $us_lang
			);
			if ($hasRights)
			{
				$updatearr['us_username'] = $us_username;
				$updatearr['us_group'] = $us_group;
			}
			if ($us_password != '') $updatearr['us_password'] = password::hash($us_password);
			$D->update('user', $updatearr, array('us_id' => $args));
			
			if ($args == $_SESSION['userInfo']['us_id'])
			{
				$_SESSION['userInfo']['us_group']	= $us_group;
				$_SESSION['userInfo']['us_name']	= $us_name;
				$_SESSION['userInfo']['us_email']	= trim($A->strPost('us_email'));
				$_SESSION['userInfo']['us_phone']	= trim($A->strPost('us_phone'));
				$_SESSION['userInfo']['us_desc']	= trim($A->strPost('us_desc'));
				$_SESSION['userInfo']['us_face']	= $A->strPost('us_face');
				$_SESSION['userInfo']['us_lang']	= $us_lang;
				//同步Cookie：未登录页面（如登录页）也跟随最近选择的语言
				$cookieLang = $us_lang != '' ? $us_lang : (isset($A->site['site_language']) ? $A->site['site_language'] : 'zh-cn');
				$A->setCookie('lang', $cookieLang, time() + 86400 * 365);
			}
			
			$A->logInsert('编辑了用户 #'.$args);
			echo 'YES';
		}
		break;
		
	case 'fc.user.delete':
		$U->checkRights('user.delete', TRUE);
		
		$args = $A->strPost('args');
		if (!preg_match('/^[0-9]+?(,[0-9]+?)*$/', $args))
		{
			echo 'ERR|'.$L->get('member.err.unselected');
		}
		else
		{
			$ids = array();
			foreach (explode(',', $args) as $id)
			{
				if (!$U->isSystemUser($id) && $U->isSystemUser())
				{
					$D->delete('user', 'us_id in('.$args.')');
					$ids[] = $id;
				}
			}
			
			$args = implode(',', $ids);
			$A->logInsert('删除了用户 #'.$args);
			echo 'YES';
		}
		break;
	
	case 'fc.user.login':
		$username = $A->strPost('username');
		$password = $A->strPost('password');
		if (trim($username) == '')
		{
			echo 'ERR|'.$L->get('member.err.username');
		}
		elseif (trim($password) == '')
		{
			echo 'ERR|'.$L->get('member.err.passwd');
		}
		else 
		{
			//登录失败限流：IP 与账号双维度，阈值见 system.settings（loginAttempts / loginWindow / loginLock）
			FCApplication::loadLibrary('loginlimit', 'member', FALSE);
			$userip = $A->getUserIP();
			$wait = loginlimit::locked($userip, $username, $A->system);
			if ($wait > 0)
			{
				exit('ERR|'.$L->get('member.err.locked', array('wait'=>$wait)));
			}
			
			$r = DB::table('user')->field('us_id,us_password')->where('us_username = ?', array($username))->row();
			if (!$r || !password::verify($password, $r['us_password']))
			{
				$left = loginlimit::fail($userip, $username, $A->system);
				if ($left < 1)
				{
					$wait = loginlimit::locked($userip, $username, $A->system);
					exit('ERR|'.$L->get('member.err.locked', array('wait'=>($wait > 0 ? $wait : 1))));
				}
				echo 'ERR|'.$L->get('member.err.login_failed', array('left'=>$left));
			}
			else 
			{
				//按当前算法升级旧散列
				if (password::needsRehash($r['us_password']))
				{
					$D->update('user', array('us_password' => password::hash($password)), array('us_id' => intval($r['us_id'])));
				}
				
				//防会话固定
				session_regenerate_id(TRUE);
				
				//记住登录：库内仅存令牌散列 Cookie仅存原值
				$token = bin2hex(openssl_random_pseudo_bytes(32));
				$D->update('user', array
				(
					'us_token' => hash('sha256', $token),
					'us_tokenexpire' => time() + 604800
				), array('us_id' => intval($r['us_id'])));
				$A->setCookie('passport', $token);
				
				$rst = DB::table('user')->where('us_id = ?', array(intval($r['us_id'])))->row();
				$_SESSION['userInfo'] = $rst;
				
				$rst = DB::table('group')->where('gr_id = ?', array(intval($rst['us_group'])))->row();
				$_SESSION['userGroup'] = $rst;
				
				if (!$U->hasRights('system.login'))
				{
					exit('ERR|'.$L->get('member.err.no_console'));
				}
				$skin = $U->getSkin();
				//Cookie 记忆上次显示皮肤 供登录页回落（与 fc.config.skin 切换时写入配对 30天滚动续写）
				$A->setCookie('skin', basename(rtrim($skin, '/')), time() + 2592000);
				//语言Cookie：登录后未登录页面（如登录页）跟随该用户选择的语言
				$loginLang = isset($_SESSION['userInfo']['us_lang']) ? language::normalize($_SESSION['userInfo']['us_lang']) : '';
				if ($loginLang == '') $loginLang = isset($A->site['site_language']) ? $A->site['site_language'] : 'zh-cn';
				$A->setCookie('lang', $loginLang, time() + 86400 * 365);
				loginlimit::clear($userip, $username);
				
				$A->logInsert('登录了系统 #'.$username);
				echo 'YES|'.$skin.'|'.$_SESSION['userInfo']['us_id'];
			}
		}
		break;
		
	case 'fc.user.loginout':
		if ($U->hasRights('system.login'))
		{
			$username = $_SESSION['userInfo']['us_username'];
			$logoutUid = intval($_SESSION['userInfo']['us_id']);
			$D->update('user', array('us_token' => '', 'us_tokenexpire' => 0), array('us_id' => $logoutUid));
			unset($_SESSION['userInfo']);
			unset($_SESSION['userGroup']);
			$A->setCookie('passport', '');
			
			$A->logInsert('退出了系统 #'.$username, $logoutUid);
		}
		echo 'YES';
		break;
	
	//发送重置密码链接
	case 'fc.user.fetchcode':
		$username = trim($A->strPost('username'));
		$email = trim($A->strPost('email'));
		if ($username == '')
		{
			echo 'ERR|'.$L->get('member.err.account_fill').'|username';
		}
		elseif (!preg_match("/^[-a-zA-Z0-9_\.]+\@([0-9A-Za-z][0-9A-Za-z-]+\.)+[A-Za-z]{2,5}$/", $email))
		{
			echo 'ERR|'.$L->get('member.err.email_invalid').'||email';
		}
		else
		{
			if (DB::table('user')->where('us_username = ? and us_email = ?', array($username, $email))->count() < 1)
			{
				echo 'ERR|'.$L->get('member.err.account_email');
			}
			else 
			{
				$M = $A->loadLibrary('email');
				//邮件语言跟随收件人设置，未设置时用站点默认语言
				$backupLocale = $L->locale();
				$mailUser = DB::table('user')->field('us_lang')->where('us_username = ? and us_email = ?', array($username, $email))->row();
				$mailLocale = !empty($mailUser['us_lang']) ? $mailUser['us_lang'] : (isset($A->site['site_language']) ? $A->site['site_language'] : '');
				if ($mailLocale != '') $L->setLocale($mailLocale);
				
				$M->sendName = $L->get('member.mail.sender');
				$M->sendEmail = $A->site['site_email'];
				$M->sendUser = $A->site['site_email'];
				$M->sendHost = $A->site['site_emailserver'];
				$M->sendPass = $A->strDeCode($A->site['site_emailpassword']);
				$time = time();
				$code = $A->strEnCode($username.'|'.$email.'|'.$time);
				$url = 'http://'.$A->site['site_domain'].$R->getPageUrl('member/fc.user.resetcode&code='.$code);
				$body = $L->get('member.mail.intro');
				$body .= $L->get('member.mail.link', array('url'=>$url));
				$body .= $L->get('member.mail.expire');
				$sent = $M->mailTo($email, $L->get('member.mail.subject'), $body, $username);
				$L->setLocale($backupLocale);
				if ($sent)
				{
					$D->update('user', array('us_resetcodetime' => $time), array('us_username' => $username));
					echo 'YES';
				}
				else echo 'ERR|'.$M->err;
			}
		}
		break;
	
	//重置密码
	case 'fc.user.resetcode':
		$code = $A->strPost('code');
		$username = trim($A->strPost('username'));
		$password_1 = trim($A->strPost('password_1'));
		$password_2 = trim($A->strPost('password_2'));
		$code = explode('|', $A->strDeCode($code));
		if (count($code) != 3)
		{
			exit('ERR|'.$L->get('member.err.param'));
		}
		if (trim($code[0]) == '' || trim($code[1]) == '' || trim($code[2]) == '')
		{
			exit('ERR|'.$L->get('member.err.param'));
		}
		if ($code[0] != $username)
		{
			exit('ERR|'.$L->get('member.err.username_wrong'));
		}
		if (DB::table('user')->where('us_resetcodetime = ? and us_username = ? and us_email = ?', array($code[2], $code[0], $code[1]))->count() < 1)
		{
			exit('ERR|'.$L->get('member.err.user_not_found'));
		}
		if (((time() - $code[2]) / 60) > 15)
		{
			exit('ERR|'.$L->get('member.err.link_expired'));
		}
		if ($password_1 == '')
		{
			echo 'ERR|'.$L->get('member.err.new_password');
		}
		elseif ($password_2 != $password_1)
		{
			echo 'ERR|'.$L->get('member.err.password_mismatch');
		}
		else 
		{
			$D->update('user', array('us_password' => password::hash($password_1), 'us_resetcodetime' => ''), array('us_username' => $username));
			$A->logInsert('重置了密码 #', $username);
			echo 'YES';
		}
		
		break;
	
	default:
		echo 'ERR|'.$L->get('member.err.invalid_request');
		break;
}
?>