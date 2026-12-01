<?php
 /**
  * 上传类...
  * 
  * @author Joe
  * @category  
  * @package fileUpload
  */
class fileupload 
{
    //文件域input名称
    public $fileInput;
    
    //原始文件名
    public $fileName;
    
    //原始文件路径
    public $filePath;
    
	//新的文件目录
	public $fileNewDir;
	
    //新的文件路径
    public $fileNewPath;
    
    //新的文件名称
    public $fileNewName;
    
    //原始文件大小
    public $fileSize;
    
    //原始文件后辍
    public $fileSuffix;
    
    //上传文件大小限制 M
    public $fileLimitSzie;
    
    //上传文件类型限制
    public $fileLimitSuffix;
    
    //上传的文件是否为图片
    public $isImage;
    
    //初始化变量
    public function __construct ()
    {
		global $A;
		
        //文件域input名称
        $this->fileInput   = 'fileInput';
        //原始文件名
        $this->fileName    = isset($_FILES[$this->fileInput]) ? $_FILES[$this->fileInput]['name'] : '';
        //原始文件路径
        $this->filePath    = isset($_FILES[$this->fileInput]) ? $_FILES[$this->fileInput]['tmp_name'] : '';
        //新的文件路径
        $this->fileNewPath = PATH_STORE.$A->config['uploadDir'].'/';
		//新文件目录
		$this->fileNewDir = 'content';
        //新的文件名称
        $this->fileNewName = rand(100, 99999).time();
        //原始文件大小
        $this->fileSize    = isset($_FILES[$this->fileInput]) ? $_FILES[$this->fileInput]['size'] : 0;
        //原始文件后辍
        $this->fileSuffix  = isset($_FILES[$this->fileInput]) ? $A->fileSuffix($_FILES[$this->fileInput]['name']) : '';
        //上传文件大小限制 M
        $this->fileLimitSzie = $A->config['uploadSize'];
        //上传文件类型限制
        $this->fileLimitSuffix = $A->config['uploadSuffix']['image'];
        //上传文件是否为图片
        $this->isImage = $A->isImage($this->fileSuffix) ? 1 : 0;
    }
    
    /**
     * 界面文案：上传提示统一走语言包（语言类未加载时回退键名）
     */
    private function text($key, $vars = array())
    {
        if (!class_exists('FCApplication')) return $key;
        $L = FCApplication::loadLibrary('language');
        return is_object($L) ? $L->get($key, $vars) : $key;
    }
    
    /**
     * 处理上传
     * 
     * @access upload
     * @return array()
     */
    public function upload()
    {
		global $A;
		
        //返回值
        $message = array
		(
            'error'         => '',
            'isImage'       => $this->isImage,
			'fileDir'		=> '',
            'fileNewName'   => '', 
            'fileName'      => $this->fileName,
            'fileWidth'     => '',
            'fileHeight'    => '',
            'fileSize'      => $this->fileSize, //字节
            'fileSuffix'    => $this->fileSuffix,
			'fileType'		=> isset($_FILES[$this->fileInput]['type']) ? $_FILES[$this->fileInput]['type'] : ''
        );
        if (!isset($_FILES[$this->fileInput]))
        {
            $message['error'] = $this->text('system.upload.no_file');
        }
        elseif (!file_exists($this->fileNewPath))
        {
            $message['error'] = $this->text('system.upload.bad_path', array('path'=>$this->fileNewPath));
        }
        elseif (!in_array($this->fileSuffix, explode(',', $this->fileLimitSuffix)))
        {
            $message['error'] = $this->text('system.upload.bad_suffix');
        }
        elseif (($this->fileSize/1024/1024) > $this->fileLimitSzie)
        {
            $message['error'] = $this->text('system.upload.size_limit', array('size'=>$this->fileLimitSzie));
        }
        elseif ($_FILES[$this->fileInput]['error'] != 0)
        {
            // PHP 上传错误代码转换
            $errorCodes = array(
                1 => $this->text('system.upload.err_ini'),
                2 => $this->text('system.upload.err_form'),
                3 => $this->text('system.upload.err_partial'),
                4 => $this->text('system.upload.err_nofile'),
                6 => $this->text('system.upload.err_tmp'),
                7 => $this->text('system.upload.err_write'),
                8 => $this->text('system.upload.err_ext')
            );
            $errorCode = $_FILES[$this->fileInput]['error'];
            $message['error'] = isset($errorCodes[$errorCode]) 
                ? $errorCodes[$errorCode] 
                : $this->text('system.upload.err_code', array('code'=>$errorCode));
        }
        else 
        {
			//新建目录
			$this->fileNewPath .= $this->fileNewDir.'/';
			if (!file_exists($this->fileNewPath))
			{
				@mkdir($this->fileNewPath, 0755);
			}
			$dir1 = date('Ym');
			$this->fileNewPath .= $dir1.'/';
			if (!file_exists($this->fileNewPath))
			{
				@mkdir($this->fileNewPath, 0755);
			}
			$dir2 = date('d');
			$this->fileNewPath .= $dir2.'/';
			if (!file_exists($this->fileNewPath))
			{
				@mkdir($this->fileNewPath, 0755);
			}
			$message['fileDir'] = $this->fileNewDir.'/'.$dir1.'/'.$dir2.'/';
			//目录创建失败即时报错 避免延迟到move_uploaded_file才报"检查权限"
			if (!is_dir($this->fileNewPath))
			{
				$message['error'] = $this->text('system.upload.mkdir');
				return $message;
			}
            //组成完整文件路径
            $this->fileNewPath .= $this->fileNewName.'.'.$this->fileSuffix;
            if (@move_uploaded_file($this->filePath,$this->fileNewPath))
			{
				$message['fileNewName'] = $this->fileNewName.'.'.$this->fileSuffix;
			}
			else
			{
				$message['error'] = $this->text('system.upload.move');
			}
            //如果是图片文件
            if ($message['isImage'])
            {
                list($width, $height, $type, $attr) = getimagesize($this->fileNewPath);
                $message['fileWidth']  = $width;
                $message['fileHeight'] = $height;
				$message['fileIcon'] = $A->fileIcon($this->fileSuffix);
            }
        }
        return $message;
    }
}
?>