<?php
/***
 * 名称：语言类（后台界面多语言）
 * Alan, 2026.11
 * http://www.fcontex.com/
 *
 * 语言判定：登录用户 us_lang → Cookie lang → 站点配置 site_language → zh-cn
 * 语言包：module/<模块>/lang/<locale>.php，嵌套数组，取值用点号
 * 缺失键回退：当前语言 → zh-cn → 键名
*/

final class language
{
	//默认与兜底语言
	const DEFAULT_LOCALE = 'zh-cn';

	//单件实例
	private static $instance = NULL;

	//应用对象
	private $app = NULL;

	//当前语言
	private $locale = self::DEFAULT_LOCALE;

	//已加载语言包：locale => module => array
	private $packs = array();

	//扁平化缓存：locale => module => array
	private $flatCache = array();

	public function __construct()
	{
		if (self::$instance)
		{
			exit('Error: Call FCApplication::loadLibrary(\'language\') to get a instance.');
		}
		$this->app = FCApplication::sharedApplication();
		$this->locale = $this->resolve();
		self::$instance = $this;
	}

	//当前语言
	public function locale()
	{
		return $this->locale;
	}

	//切换当前语言（仅本请求内有效）
	public function setLocale($locale)
	{
		$locale = self::normalize($locale);
		if (in_array($locale, $this->available()))
		{
			$this->locale = $locale;
		}
		return $this->locale;
	}

	//可用语言：扫描内核语言包目录，新增语言只需放入文件
	public function available()
	{
		static $list = NULL;
		if ($list !== NULL) return $list;

		$list = array();
		$dir = PATH_MODULES.'system/lang/';
		if (is_dir($dir))
		{
			$handle = opendir($dir);
			while (($name = readdir($handle)) !== FALSE)
			{
				if (substr($name, -4) != '.php') continue;
				$code = self::normalize(substr($name, 0, -4));
				if ($code != '') $list[] = $code;
			}
			closedir($handle);
		}
		sort($list);
		if (empty($list)) $list = array(self::DEFAULT_LOCALE);
		//默认语言置首，便于下拉与安装向导展示
		if (($idx = array_search(self::DEFAULT_LOCALE, $list)) !== FALSE)
		{
			unset($list[$idx]);
			array_unshift($list, self::DEFAULT_LOCALE);
		}
		return $list;
	}

	//语言显示名（未知语言回退语言代码）
	public static function name($locale)
	{
		$names = array
		(
			'zh-cn' => '简体中文',
			'en-us' => 'English'
		);
		$locale = self::normalize($locale);
		return isset($names[$locale]) ? $names[$locale] : $locale;
	}

	//语言代码归一化
	public static function normalize($locale)
	{
		$locale = strtolower(trim((string)$locale));
		$locale = str_replace('_', '-', $locale);
		return preg_match('/^[a-z]{2}(-[a-z]{2})?$/', $locale) ? $locale : '';
	}

	//取文案：$L->get('system.logs.title') / $L->get('system.logs.confirm_delete', array('ids'=>'1,2'))
	public function get($key, $vars = array())
	{
		$parts = explode('.', $key);
		$module = array_shift($parts);

		$value = $this->find($this->locale, $module, $parts);
		if ($value === NULL) $value = $this->find(self::DEFAULT_LOCALE, $module, $parts);
		if ($value === NULL) $value = $key;

		if (!empty($vars) && is_array($vars))
		{
			$replace = array();
			foreach ($vars as $k => $v)
			{
				$replace['{'.$k.'}'] = $v;
			}
			$value = strtr($value, $replace);
		}
		return $value;
	}

	//是否存在指定键
	public function has($key)
	{
		$parts = explode('.', $key);
		$module = array_shift($parts);
		return $this->find($this->locale, $module, $parts) !== NULL
			|| $this->find(self::DEFAULT_LOCALE, $module, $parts) !== NULL;
	}

	//返回模块语言包的扁平数组（含模块前缀，供前端使用）
	public function flat($module)
	{
		if (isset($this->flatCache[$this->locale][$module]))
		{
			return $this->flatCache[$this->locale][$module];
		}

		$data = array();
		$this->flatten($data, $module, $module, $this->load(self::DEFAULT_LOCALE, $module));
		$this->flatten($data, $module, $module, $this->load($this->locale, $module));
		$this->flatCache[$this->locale][$module] = $data;
		return $data;
	}

	//输出前端语言包脚本（可一次传入多个模块：js('system', 'member') 或 js(array('system','member'))）
	public function js($module)
	{
		$modules = is_array($module) ? $module : func_get_args();
		$data = array();
		foreach ($modules as $name)
		{
			$data = array_merge($data, $this->flat($name));
		}
		$json = json_encode($data, JSON_UNESCAPED_UNICODE);
		return '<script type="text/javascript">window.FC_LANG = '.$json.';</script>';
	}

	/***
	 * 模块元数据覆盖（第三方模块缺键时显示 module.php 原文）
	 * 语言包内结构：'meta' => array('basic'=>array('name'=>..,'desc'=>..), 'menus'=>array(动作=>名称), 'rights'=>array(权限键=>名称))
	*/
	public function meta($module, $group, $key, $default = '')
	{
		foreach (array($this->locale, self::DEFAULT_LOCALE) as $locale)
		{
			$data = $this->load($locale, $module);
			if (isset($data['meta'][$group][$key]) && is_scalar($data['meta'][$group][$key]))
			{
				return $data['meta'][$group][$key];
			}
		}
		return $default;
	}

	//模块名
	public function moduleName($module, $default)
	{
		return $this->meta($module, 'basic', 'name', $default);
	}

	//模块描述
	public function moduleDesc($module, $default)
	{
		return $this->meta($module, 'basic', 'desc', $default);
	}

	//菜单项名称（键为模块动作，如 fc.settings）
	public function menuLabel($module, $action, $default)
	{
		return $this->meta($module, 'menus', $action, $default);
	}

	//权限项名称（键为权限键，如 system.logs.select）
	public function rightLabel($module, $key, $default)
	{
		return $this->meta($module, 'rights', $key, $default);
	}

	//递归扁平化：嵌套数组转点号键
	private function flatten(&$target, $module, $prefix, $data)
	{
		if (!is_array($data)) return;
		foreach ($data as $key => $value)
		{
			$full = $prefix.'.'.$key;
			if (is_array($value))
			{
				$this->flatten($target, $module, $full, $value);
			}
			else
			{
				$target[$full] = $value;
			}
		}
	}

	//在指定语言包中按路径查找
	private function find($locale, $module, $parts)
	{
		$data = $this->load($locale, $module);
		foreach ($parts as $part)
		{
			if (!is_array($data) || !isset($data[$part])) return NULL;
			$data = $data[$part];
		}
		return is_scalar($data) ? $data : NULL;
	}

	//加载语言包（每个文件只引入一次）
	private function load($locale, $module)
	{
		if (isset($this->packs[$locale][$module]))
		{
			return $this->packs[$locale][$module];
		}

		$data = array();
		$file = PATH_MODULES.$module.'/lang/'.$locale.'.php';
		if (is_file($file))
		{
			$result = include $file;
			if (is_array($result)) $data = $result;
		}
		$this->packs[$locale][$module] = $data;
		return $data;
	}

	//语言判定
	private function resolve()
	{
		$available = $this->available();
		$candidates = array();

		if (isset($_SESSION['userInfo']['us_lang'])) $candidates[] = $_SESSION['userInfo']['us_lang'];
		$candidates[] = $this->app->getCookie('lang');
		if (isset($this->app->site['site_language'])) $candidates[] = $this->app->site['site_language'];

		foreach ($candidates as $code)
		{
			$code = self::normalize($code);
			if ($code != '' && in_array($code, $available)) return $code;
		}
		return self::DEFAULT_LOCALE;
	}
}
?>
