<?php
include __DIR__ . '/adminauthjson.php';
include __DIR__ . '/articles/classes/articleslistcompiler.php';
include __DIR__ . '/articles/classes/articlesawslistcompiler.php';
include_once __DIR__ . '/articles/classes/postlib.php';
include_once DOC_ROOT . '/p/ctrl/classes/cstaticpagescompiler.php';
include_once DOC_ROOT . '/p/ctrl/classes/cawsstaticpagescompiler.php';
include_once DOC_ROOT . '/p/ctrl/classes/markdowncode.php';

class ArticlePost extends AdminAuthJson {	
	/** @property string */
	//public $ = '';
	
	public function __construct() {
		parent::__construct();
		$this->table = 'pages';
		$this->treq('title');
		$this->treq('body', 'content_block');
		$this->treq('url');
		$this->treq('heading');
		$this->treq('defaultLogo', 'logo');
		$this->ireq('category', 'category_id');
		
		$this->treq('description');
		$this->treq('keywords');
		$this->treq('og_description');
		$this->treq('og_title');
		$this->treq('og_image');
		$this->tsreq('menu_heading');
		$this->tsreq('right_menu_secondary_text');
		$this->breq('hidden_in_list');
		$this->breq('is_hidden');
		
		$errors = [];
		
		if ($this->_validate($errors)) {
			$id = ireq('id');
			$this->_setLogo($id, str_replace(['https://', 'http://'], ['', ''], SCHEME_HOST), DOC_ROOT);
			$sql = '';
			if ($id) {
				$sql = $this->updateQuery(('id = ' . $id), ['updated_at' => now()]);
				//die($sql);
			} else {
				$sql = $this->insertQuery([]);
			}
			
			$newId = query($sql);
			if (!$id) {
				$id = $newId;
				$sDate = now();
			} else {
				$sDate = dbvalue("SELECT created_at FROM {$this->table} WHERE id = {$id}");
				if (!$sDate) {
					$sDate = now();
				}
			}
			
			$compiler = new CStaticPagesCompiler();
			$comiErr = '';
			if (intval($this->is_hidden) != 1) {
				$mCode = new MarkdownCode();
				$this->content_block = $mCode->processText($this->content_block);
				$compiler->compile(1, $this->url, $this->title, $this->heading, $this->content_block,
														$this->description,
														$this->keywords,
														$this->og_title,
														$this->og_description,
														$this->og_image,
														$sDate,
														$id
														);
				
				$comiErr = $compiler->emsg;
			} else {
				$compiler->removePage($this->url);
			}
			
			
			$oCompilerList = new ArticlesListCompiler();
			$oCompilerList->compileMainList();
			
			
			$awsCompiler = new CAwsStaticPagesCompiler();
			$awsCompErr = '';
			if (intval($this->is_hidden) != 1) {
				$awsCompiler->compile(2, $this->url, $this->title, $this->heading, $this->content_block,
												$this->description,
												$this->keywords,
												$this->og_title,
												$this->og_description,
												$this->og_image,
												$sDate,
												$id
												);
			
				$awsCompErr = $awsCompiler->emsg;
			} else {
				$awsCompiler->removePage($this->url);
			}
			
			$awsCompilerList = new ArticlesAwsListCompiler();
			$awsCompilerList->compileMainList();
			
			$postLib = new PostLib();
			$row = dbrow("SELECT * FROM pages WHERE id = {$id};");
			$row = (object)$row;
			$row->master = 0;
			$row->hat = 0;
			$row->selfadvblock_id_top = 0;
			$row->quest_id = 0;
			$row->selfadvblock_id_bottom = 0;
			$row->is_menu = 0;
			$row->is_left_menu = 0;
			$row->is_deleted = intval($row->is_deleted) > 0 ? $row->is_deleted : 0;
			
			$syncResult = $postLib->syncSend($row);
			
			json_ok('id', $id, 'comiErr', $comiErr, 'awsCompErr', $awsCompErr, '$syncResult', $syncResult);
		}
		json_error_arr(['errors' => $errors]);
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
	/**
	 * @description Проверка, заполнены ли поля TODO test it
	*/
	private function _validate(array &$errors) : bool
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
}
