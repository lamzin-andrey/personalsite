<?php
include_once DOC_ROOT . '/q/q/baseapp.php';


class PostLib extends BaseApp {
	// It fields from StdClass first arg
	public /*int*/ $id = '';
	private /*string*/ $title = '';
	private /*string*/ $body = ''; // content_block ?
	private /*string*/ $content_block = '';
	private /*string*/ $url = '';
	private /*string*/ $heading = '';
	private /*string*/ $logo = ''; // defaultLogo ?
	private /*int*/ $category = ''; // category_id
	private /*int*/ $category_id = 0; // category_id
	private /*string*/ $description = '';
	private /*string*/ $keywords = '';
	private /*string*/ $og_description = '';
	private /*string*/ $og_title = '';
	private /*string*/ $og_image = '';
	private /*string*/ $menu_heading = '';
	private /*string*/ $right_menu_secondary_text = '';
	private /*bool*/ $hidden_in_list = false;
	private /*bool*/ $is_hidden = false;
	// end first arg
	
	
	public function unisave($table, $data)
	{
		$id = $data->id;
		if (isset($data->rating)) {
			$rating = (int)dbvalue("SELECT rating FROM {$table} WHERE id = {$id};");
			if ($rating) {
				$data->rating = $rating;
			}
		}
		$this->insertUniQuery($table, $data);
		
	}
	
	public function insertUniQuery($table, $data) {
		$keys = [];
		$values = [];
		$sql = "INSERT INTO $table ({keys}) VALUES({values}) ON DUPLICATE KEY UPDATE id = {$data->id};";
		foreach ($data as $k => $v) {
			$keys[] = "`{$k}`";
			/*if ($k == 'content_block') {
				$v = 'xxx';
			}*/
			db_safeString($v);
			$values[] = "'{$v}'";
		}
		$sql = str_replace('{keys}', implode(', ', $keys), $sql);
		$sql = str_replace('{values}', implode(', ', $values), $sql);
		// die($sql);
		query($sql);
	} 
	
	public function __construct()
	{
		parent::__construct();
		$this->table = 'pages';
	}
	
	
	public function syncSend(/*StdClass*/ $fields, /*string*/ $table = 'pages') /*:StdClass*/
	{
		$r = new StdClass();
		$r->status = 'ok';
		$logoId = $fields->logo;
		foreach ($fields as $k => $v) {
			if ($k != 'id') {
				if (is_array($v)) {
					print_r($v);
					die($k);
				}
				
				$fields->$k = utils_cyrcompress(utils_utf8(strval($v)));
			}
		}
		
		$file = 'landlib.ru/t/echbox/0list.json';
		$aws = new CLandLibSiteSaver();
		$path = $file;
		$rd = $aws->read($path);
		$rd = json_decode($rd, false);
		if (!is_object($rd)) {
			$rd = new StdClass();
		}
		$id = $fields->id;
		if (!isset($rd->$table)) {
			$rd->$table = new StdClass();
		}
		$pages = $rd->$table;
		$pages->$id = $fields;
		$rd->$table = $pages;
		
		if (!isset($rd->logos)) {
			$rd->logos = new StdClass();
		}
		$logos = $rd->logos;
		
		$row = (object)dbrow('SELECT * FROM logos WHERE id = ' . $logoId);
		foreach ($row as $k => $v) {
			if ($k != 'id') {
				$row->$k = utils_cyrcompress(strval($v));
			}
		}
		$logos->$logoId = $row;
		$rd->logos = $logos;
		$s = json_encode($rd);
		$r->status = $aws->write($path, $s);
		
		return $r;
	}
	
	public function save(/*StdClass*/ $fields, /*string*/ $host, /*string*/ $docRoot) /* : StdClass*/
	{	
		$r = new StdClass();
		$r->errors = [];
		$r->id = 0;
		$r->sDate = '';
		$r->logo = '';
		
		$this->table = 'pages';
		
		// $fields->category_id = $fields->category;
		
		foreach ($fields as $k => $v) {
			$this->$k = $v;
			$this->request[$k] = $v;
		}
		
		$errors = [];
		
		if ($this->_validate($errors)) {
			$id = dbvalue("SELECT id FROM pages WHERE id = {$this->id};");
			$this->_setLogo($id, $host, $id);
			$r->logo = $this->logo;
			$sql = '';
			if ($id) {
				$sql = $this->updateQuery(('id = ' . $id), ['updated_at' => now()]);
			} else {
				$sql = $this->insertQuery([]);
			}
			// die($sql);
			$newId = query($sql);
			if (!$id) {
				$r->id = $id = $newId;
				$sDate = now();
			} else {
				$r->id = $id;
				$sDate = dbvalue("SELECT created_at FROM {$this->table} WHERE id = {$id}");
				if (!$sDate) {
					$sDate = now();
				}
			}
			
			return $r;
		} else {
			$r->errors = $errors;
		}
		return $r;
	}
	
	/**
	 * @description Проверка, заполнены ли поля TODO test it
	*/
	private function _validate(/*array*/ &$errors) /*: bool*/
	{
		//title
		$this->_setRequiredError('title', 'Title', $errors);
		
		//heading
		$this->_setRequiredError('heading', 'Heading Article', $errors);
		
		//content_block
		$this->_setRequiredError('content_block', 'Article', $errors);
		
		//category
		if (!$this->category_id ) {
			$errors['category_id'] = l('field-required', 0, l('Category', 1));
		}
		if (count($errors)) {
			return false;
		}
		return true;
	}
	
	/**
	 * @description Установить ошибку Поле обязательно
	 * @param string $varname
	 * @param string $localizeKey
	 * @param array &$errors
	*/

	private function _setRequiredError(string $varname, string $localizeKey, array &$errors)
	{
		if (!strlen($this->$varname) ) {
			$errors[$varname] = l('field-required', 0, l($localizeKey, 1));
		}
	}
	
	/**
	 * @description Записывает в таблицу logos данные файла, если его там нет. Заменяет $this->logo с пути на logos.id 
	*/
	private function _setLogo($id, /*string*/ $host, /*string*/ $docRoot)
	{
		$s = $this->logo;
		if (!file_exists($docRoot . '/' . $s) && $host != 'mh.loc' && $host != 'wkard.ru') {
			return;
		}
		$exId = dbvalue("SELECT id FROM logos WHERE path='{$s}'");
		if ($exId) {
			$this->request['logo'] = $this->logo = $exId;
			return;
		} else {
			// это добавлено, чтобы можно было сохранять статьи с изображениями, которых нет на локале
			if (!file_exists($docRoot . '/' . $s) && $host != 'mh.loc' && $host != 'wkard.ru') {
				$exId = dbvalue("SELECT logo FROM pages WHERE id='{$id}'");
				$this->request['logo'] = $this->logo = $exId;
				return;
			}
		}
		$srcname = treq('srcFileName');
		$this->request['logo'] = $this->logo = query("INSERT INTO logos (`path`, `name`, `is_deleted`) VALUES ('{$s}', '{$srcname}', '0')");
		
		if ($this->logo) {
			query("UPDATE logos SET delta = id WHERE id = {$this->logo}");
		}
	}
}
