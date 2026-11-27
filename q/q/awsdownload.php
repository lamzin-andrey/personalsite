<?php

define('DOC_ROOT', '/opt/lampp/htdocs/mh.loc/www');

require_once __DIR__ . '/laws.php';
require_once DOC_ROOT . '/p/ctrl/classes/landlibsaver.php';
require_once DOC_ROOT . '/q/q/utils.php';

class Cw7zSiteSaver extends LandAws {
	
	protected string $bucketName  = 'w7z.su';
	
	public function __construct()
	{
		parent::__construct();
	}
}

function zIsDir(string $s):bool
{
	$enc = 'UTF-8';
	$sz = mb_strlen($s, $enc);
	$ch = mb_substr($s, $sz - 1, 1, $enc);
	// echo "parse `{$s}`, get ch = `{$ch}`\n";
	return $ch === '/';
}



function dwnl(string $path = '', LandAws $a){
	$ls = $a->getList($path);
	foreach ($ls as $s) {
		echo "process `$s`\n";
		if ($s == $path) {
			echo "continue;\n";
			continue;
		}
		if (zIsDir($s)) {
			$next = $s;
			echo "s = `{$s}`, Will recurse `{$next}`\n";
			dwnl($next, $a);
		} else {
			$fullname = $s;
			$c = $a->read($fullname);
			$localDir = __DIR__ . '/__dwnl__/' . $path;
			$localDir = preg_replace("#/$#", '', $localDir);
			echo "Will make `{$localDir}`\n";
			utils_createDir($localDir);
			
			$localFile = __DIR__ . '/__dwnl__/' . $s;;
			echo "Will write `{$localFile}`\n";
			file_put_contents($localFile, $c);
			
		}
	}
}

// $a = new LandAws(); // for maxez.ru
$a = new CLandLibSiteSaver(); // for landlib.ru
// $a = new Cw7zSiteSaver(); // for w7z.su
dwnl('', $a);
