<?php
//PHP 5.6!
require_once __DIR__ . '/portfoliolistcompiler.php';
require_once __DIR__ . '/rightawsmenucompiler.php';



class PortfolioAwsListCompiler extends PortfoliolistCompiler {

	
	public function __construct()
	{
		parent::__construct();
		$this->tpl = DOC_ROOT . '/p/view/site/masters/landlib/landlibfirst.html';
		$this->listItemTpl = DOC_ROOT . '/p/view/site/masters/landlib/portfolio/listitem.html';
		$this->timeTpl = DOC_ROOT . '/p/view/site/masters/landlib/portfolio/time.html';
		$this->assignArticlesTpl = DOC_ROOT . '/p/view/site/masters/landlib/portfolio/articles.html';
		$this->assignArticleItemTpl = DOC_ROOT . '/p/view/site/masters/landlib/portfolio/articleitem.html';
		$this->workLinkTpl = DOC_ROOT . '/p/view/site/masters/landlib/portfolio/worklink.html';
		$this->outerWorkLinkTpl = DOC_ROOT . '/p/view/site/masters/landlib/portfolio/outerworklink.html';
		$this->breadCrumbsTpl = DOC_ROOT . '/p/view/site/masters/landlib/bc/bc.html';
		$this->breadCrumbTpl = DOC_ROOT . '/p/view/site/masters/landlib/bc/bc_item.html';
		$this->displayDate = l('Updated', true) . date(' d.m.Y ') . l('at', true) . date(' H:i');
	}
	
	/**
	 * @description 
	*/
	private function _setRightMenu()
	{
		$this->rightMenu = '';
		$oRightMenuCompiler = new RightAwsMenuCompiler();
		$oRightMenuCompiler->nProductId = 0;
		$oRightMenuCompiler->loadData();
		$this->rightMenu = $oRightMenuCompiler->compile(false);
	}
	
	/**
     * @description Вернуть код счетчика liveInternet
     * @return string
    */
    protected function _getLiveinternetCounterHtml()
    {
		return Liveinternet::getHtml('/p/view/site/masters/landlib/counters/liveinternet.html');
	}
	
	protected function _save($content)
    {	
		$path = str_replace(DOC_ROOT, '', $this->outputFile);
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		// echo("CAwsStaticPagesCompiler::saveContent save path `$path`");
		$s = $aws->write($path, $content);
	}
}
