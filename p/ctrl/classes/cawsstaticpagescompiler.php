<?php
require_once DOC_ROOT . '/p/ctrl/classes/cstaticpagescompiler.php';
require_once DOC_ROOT . '/p/ctrl/classes/landlibsaver.php';

class CAwsStaticPagesCompiler extends CStaticPagesCompiler {
	
	private CLandLibSiteSaver $aws;
	
	protected function saveContent(string $path, string $content) : void
    {
		$aws = new CLandLibSiteSaver();
		$path = substr($path, 1);
		//die($path);
		$s = $aws->write($path, $content);
		//die($s);
	}
}
