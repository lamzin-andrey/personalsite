<?php
//PHP 5.6!
require_once __DIR__ . '/../../../../q/q/config.php';

require_once __DIR__ . '/portfoliocompiler.php';
require_once __DIR__ . '/rightawsmenucompiler.php';

require_once DOC_ROOT . '/p/ctrl/classes/liveinternet.php';

require_once DOC_ROOT . '/p/ctrl/classes/landlibsaver.php';


class PortfolioAwsCompiler extends PortfolioCompiler {

	public function __construct(PortfolioCompiler $dataObject)
	{
		$props = get_object_vars($dataObject);
		foreach ($props as $name => $v) {
			$this->$name = $dataObject->$name;
		}
		
		$this->tpl = DOC_ROOT . '/p/view/site/masters/landlib/landlibfirst.html';
		
		$this->breadCrumbsTpl = DOC_ROOT . '/p/view/site/masters/landlib/bc/bc.html';
		$this->breadCrumbsItemTpl = DOC_ROOT . '/p/view/site/masters/landlib/bc/bc_item.html';
		
		$this->displayDate = l('Updated', true) . date(' d.m.Y ') . l('at', true) . date(' H:i');
	}
	
	protected function _save($content)
    {	
		$path = str_replace(DOC_ROOT, '', $this->outputFile);
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		// echo("CAwsStaticPagesCompiler::saveContent save path `$path`");
		$s = $aws->write($path, $content);
	}
	
	public function remove()
	{
		$path = str_replace(DOC_ROOT, '', $this->outputFile);
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		// echo("CAwsStaticPagesCompiler::saveContent save path `$path`");
		$s = $aws->delete($path);
	}
	
	/**
	 * @description 
	*/
	protected function _setRightMenu()
	{
		$this->rightMenu = '';
		$oRightMenuCompiler = new RightAwsMenuCompiler();
		$oRightMenuCompiler->nProductId = $this->nProductId;
		$oRightMenuCompiler->loadData();
		$this->rightMenu = $oRightMenuCompiler->compile(false, false);
	}
	/**
     * @description Вернуть код счетчика liveInternet
     * @return string
    */
    protected function _getLiveinternetCounterHtml()
    {
		return Liveinternet::getHtml('/p/view/site/masters/landlib/counters/liveinternet.html');
	}
}
