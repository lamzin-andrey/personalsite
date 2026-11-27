<?php
//PHP 5.6!
require_once __DIR__ . '/../../classes/rightmenucompilerbase.php';

class AwsArticlesRightMenuCompiler extends RightMenuCompilerBase {
	public function __construct() {
		$this->sFolder = 'articles';
		parent::__construct();
		
		$subpath = '/p/view/site/masters/landlib/right_menu/';
		
		$this->tpl = DOC_ROOT . $subpath . $this->sFolder . '/layout.html';
		$this->itemTpl = DOC_ROOT . $subpath . $this->sFolder . '/item.html';
		$this->secondaryTpl = DOC_ROOT . $subpath . $this->sFolder . '/secondary.html';
		$this->displayDate = '';
	}
	
}
