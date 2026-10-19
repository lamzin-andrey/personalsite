<?php

require_once DOC_ROOT . '/q/q/laws.php';

class CLandLibSiteSaver extends LandAws {
	
	protected string $bucketName  = 'landlib.ru';
	
	public function __construct()
	{
		parent::__construct();
	}
}


