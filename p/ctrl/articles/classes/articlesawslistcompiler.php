<?php

require_once DOC_ROOT . '/p/ctrl/articles/classes/articleslistcompiler.php';
require_once DOC_ROOT . '/p/ctrl/classes/landlibsaver.php';
require_once DOC_ROOT . '/p/ctrl/articles/classes/awsarticlesrightmenucompiler.php';
require_once DOC_ROOT . '/p/ctrl/articles/classes/postlib.php';

class ArticlesAwsListCompiler extends ArticlesListCompiler {
	
	public function __construct()
	{
		// TODO просто перегрузим этот конструктор и метод про счётчики
		$this->tpl = DOC_ROOT . '/p/view/site/masters/landlib/articlelist.html';
		$this->listItemTpl = DOC_ROOT . '/p/view/site/masters/landlib/articles/listitem.html';
		$this->displayDate = l('Updated', true) . date(' d.m.Y ') . l('at', true) . date(' H:i');
	}
	
	/**
	 * 
     * @description Вернуть код счетчика liveInternet
     * @return string
    */
    protected function _getLiveinternetCounterHtml()
    {
		return Liveinternet::getHtml('/p/view/site/masters/landlib/counters/liveinternet.html');
	}
	
	/**
	 * @description
	 * @param string $s
	*/
	protected function _save($s)
	{
		$path = str_replace(DOC_ROOT, '', $this->outputFile);
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		$s = $aws->write($path, $s);
	}
	
	/**
	 * @description 
	*/
	protected function _setRightMenu()
	{
		$this->rightMenu = '';
		//$oRightMenuCompiler = new RightMenuCompiler();
		$oRightMenuCompiler = new AwsArticlesRightMenuCompiler();
		$oRightMenuCompiler->loadData();
		$this->rightMenu = $oRightMenuCompiler->compile(false);
	}
	
}
