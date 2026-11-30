<?php
require_once DOC_ROOT . '/p/ctrl/classes/cstaticpagescompiler.php';
require_once DOC_ROOT . '/p/ctrl/classes/landlibsaver.php';
require_once DOC_ROOT . '/p/ctrl/articles/classes/awsarticlesrightmenucompiler.php';

class CAwsStaticPagesCompiler extends CStaticPagesCompiler {
	
	private CLandLibSiteSaver $aws;
	
	
	protected function setCounters(string $s):string
    {
		return str_replace('{LIVEINTERNET}', Liveinternet::getHtml('/p/view/site/masters/landlib/counters/liveinternet.html'), $s);        
	}
	
	protected function saveContent(string $path, string $content) : void
    {
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		// echo("CAwsStaticPagesCompiler::saveContent save path `$path`");
		$s = $aws->write($path, $content);
		//die($s);
	}
	
	public function removePage(string $destFilePath)
    {
		$path = $destFilePath . 'index.html';
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		$aws->delete($path);
	}
	
	protected function setUrlHost(string $s):string
    {
		return str_replace(SCHEME_HOST, STATIC_SITE_HOST, $s);
	}
	
	protected function compileRightMenu(string $s, int $nId) : string
	{
		$sRightMenu = '';
		$oRightMenuCompiler = new AwsArticlesRightMenuCompiler();
		$oRightMenuCompiler->nArticleId = $nId;
		$oRightMenuCompiler->sFolder = 'articles';
		$oRightMenuCompiler->loadData();
		$sRightMenu = $oRightMenuCompiler->compile(false);
		return str_replace('{RIGHT_MENU}', $sRightMenu, $s);
	}
}
