<?php
//PHP 5.6!
require_once __DIR__ . '/../../classes/rightmenucompilerbase.php';



class RightAwsMenuCompiler extends RightMenuCompilerBase {
	public function __construct()
	{
		parent::__construct();
		$subPath = '/p/view/site/masters/landlib/right_menu/';
		$this->tpl = DOC_ROOT . $subPath . $this->sFolder . '/layout.html';
		$this->itemTpl = DOC_ROOT . $subPath . $this->sFolder . '/item.html';
		$this->secondaryTpl = DOC_ROOT . $subPath . $this->sFolder . '/secondary.html';
		$this->displayDate = '';
	}
	
	public function compile($bSaveNow = true, $dbg = false)
	{
		return parent::compile($bSaveNow, false);
	}
}
