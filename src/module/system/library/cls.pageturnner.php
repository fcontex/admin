<?php
/***
 * 名称：数据分页类
 * Joe, 2012.03
 * http://www.fcontex.com/
 * 职责：只负责页码计算与翻页条渲染，不接触数据库
 * 用法：$items = DB::table('content')->order('ct_id', 'desc')->page($pager);
*/

final class pageturnner
{
	public $size = 50;  //页大小
	public $page = 1;   //当前页
	
	public $radius = 2;  //翻页条半径
	public $linker = ''; //翻页链接
	public $turnner = ''; //翻页条
	
	public $prev = '';  //上一页链接
	public $next = '';  //下一页链接
	
	public $total = 0;  //总记录数
	public $pages = 0;  //总页数
	
	public $pageStart = 0;  //起始页
	public $pageStop  = 0;  //结束页
	
	public $style = 'Default';
	
	/***
	 * 根据总记录数计算页码并渲染翻页条
	*/
	public function build($total)
	{
		$this->total = intval($total);
		if ($this->size < 1) $this->size = 1;
		$this->pages = intval(ceil($this->total / $this->size));
		
		if (!$this->linker) $this->parseLinker();
		
		//当前分页
		if ($this->page === 'last') $this->page = $this->pages;
		if (!is_numeric($this->page)) $this->page = 1;
		if ($this->page > $this->pages) $this->page = $this->pages;
		if ($this->page < 1) $this->page = 1;
		$this->page = intval($this->page);
		
		//以半径算出始终显示页码数
		$pageNum = $this->radius * 2 + 1;
		
		//开始页码
		$this->pageStart = $this->page - $this->radius;
		
		//结束页码
		$this->pageStop = ($this->page + $this->radius) < $pageNum ? $pageNum : $this->page + $this->radius;
		$this->pageStop = $this->pageStop > $this->pages ? $this->pages : $this->pageStop;
		
		//补齐页码
		$this->pageStart = ($this->pageStop - $this->page) < $this->radius ? $this->pageStart - ($this->radius - ($this->pageStop - $this->page)) : $this->pageStart;
		$this->pageStart = $this->pageStart < 1 ? 1 : $this->pageStart;
		
		$style = 'style'.$this->style;
		$this->$style();
	}
	
	/***
	 * 由当前请求自动生成翻页链接
	 * 已显式设置 linker 的场合不调用
	*/
	private function parseLinker()
	{
		$query = array();
		if (!empty($_SERVER['QUERY_STRING']))
		{
			foreach (explode('&', $_SERVER['QUERY_STRING']) as $pair)
			{
				if ($pair === '' || strpos($pair, 'page=') === 0) continue;
				$query[] = $pair;
			}
		}
		$query[] = 'page={p}';
		
		$this->linker = URL_SITE.'?'.implode('&', $query);
		if (isset($_GET['page'])) $this->page = intval($_GET['page']);
	}
	
	/***
	 * 界面文案：后台与前台共用翻页条，统一走语言包
	 * 语言类由启动文件加载，此处按库方式取同一实例
	*/
	private function text($key, $vars = array())
	{
		$L = FCApplication::loadLibrary('language');
		return is_object($L) ? $L->get($key, $vars) : $key;
	}
	
	//默认翻页条模板
	private function styleDefault()
	{
		//翻页条开始
		$this->turnner = '<div class="turnner" id="turnner"><div>';
				
		//首页
		if ($this->pageStart > 1)
		{
			$this->turnner .= '<a title="'.$this->text('system.page.first').'" href="'. str_replace("{p}","1",$this->linker) .'">1..</a>';
		}
		
		//上一页
		if ($this->page <= 1)
		{
			$this->prev = '';
			$this->turnner .= '<a title="'.$this->text('system.page.prev').'" href="javascript:void(0)">«</a>';
		}
		else
		{
			$this->prev = str_replace("{p}",($this->page-1),$this->linker);
			$this->turnner .= '<a title="'.$this->text('system.page.prev').'" href="'. $this->prev .'">«</a>';
		}
		
		//第_页
		for ($p=$this->pageStart; $p<=$this->pageStop; $p++)
		{
			if ($p == $this->page)
			{
				$this->turnner .= '<a title="'.$this->text('system.page.number', array('page'=>$p)).'" class="c">'. $p .'</a>';
			}
			else
			{
				$this->turnner .= '<a title="'.$this->text('system.page.number', array('page'=>$p)).'" href="'. str_replace('{p}',$p,$this->linker) .'">'. $p .'</a>';
			}
		}
				
		//下一页
		if ($this->page >= $this->pages)
		{
			$this->next = '';
			$this->turnner .= '<a title="'.$this->text('system.page.next').'" href="javascript:void(0)">»</a>';
		}
		else
		{
			$this->next = str_replace("{p}",($this->page+1),$this->linker);
			$this->turnner .= '<a title="'.$this->text('system.page.next').'" href="'. $this->next .'">»</a>';
		}
		
		//末页
		if ($this->pageStop < $this->pages)
		{
			$this->turnner .= '<a title="'.$this->text('system.page.last').'" href="'. str_replace('{p}',$this->pages,$this->linker) .'">..'. $this->pages .'</a>';
		}
		//统计
		$this->turnner .= '<span><label class="total">'.$this->text('system.page.size', array('size'=>$this->size)).'</label> <label class="total">'.$this->text('system.page.total', array('total'=>$this->total)).'</label></span>';
		
		//翻页条结束
		$this->turnner .= '</div></div>';
	}

	//简化版翻页条
	private function styleSimple()
	{
		//翻页条开始
		$this->turnner = '<div class="turnner" id="turnner">';
		
		//首页
		if ($this->pageStart > 1)
		{
			$this->turnner .= '<a title="'.$this->text('system.page.first').'" href="'. str_replace("{p}","1",$this->linker) .'">1..</a>';
		}
		
		//第_页
		for ($p=$this->pageStart; $p<=$this->pageStop; $p++)
		{
			if ($p == $this->page)
			{
				$this->turnner .= '<a title="'.$this->text('system.page.number', array('page'=>$p)).'" class="c">'. $p .'</a>';
			}
			else
			{
				$this->turnner .= '<a title="'.$this->text('system.page.number', array('page'=>$p)).'" href="'. str_replace('{p}',$p,$this->linker) .'">'. $p .'</a>';
			}
		}		
		
		//末页
		if ($this->pageStop < $this->pages)
		{
			$this->turnner .= '<a title="'.$this->text('system.page.last').'" href="'. str_replace('{p}',$this->pages,$this->linker) .'">..'. $this->pages .'</a>';
		}

		//翻页条结束
		$this->turnner .= '</div>';
	}
}
?>
