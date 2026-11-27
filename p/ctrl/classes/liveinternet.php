<?php
class Liveinternet {
	/**
	 * @description Set Logotype
	 * @return string
	*/
	static public function getHtml(string $path = '/p/view/site/masters/counters/liveinternet.html')
	{
		$sFile = DOC_ROOT . $path;
		if (!file_exists($sFile)) {
			return '';
		}
		return file_get_contents($sFile);
	}
}
