<?php
/**
* webvars 
*
* webvars
*
* @package MajorDoMo
* @author Serge Dzheigalo <jey@tut.by> http://smartliving.ru/
* @version 0.4 (wizard, 00:01:48 [Jan 06, 2011])
*/
if (!defined('DEF_TYPE_OPTIONS')) {
    Define('DEF_TYPE_OPTIONS', '0=PING (HOST)|1=WEB PAGE (URL)'); // options for 'HOST TYPE'
}
//
//
class webvars extends module {
/**
* webvars
*
* Module class constructor
*
* @access private
*/
function __construct() {
  $this->name="webvars";
  $this->title="<#LANG_MODULE_WEBVARS#>";
  $this->module_category="<#LANG_SECTION_OBJECTS#>";
  $this->checkInstalled();
}
/**
* Load the module dictionary on demand for API/cron contexts.
*
* @access private
*/
private function loadLanguage() {
  static $loaded = false;
  if ($loaded) {
   return;
  }
  $loaded = true;
  if (!defined('ROOT')) {
   return;
  }
  $lang = defined('SETTINGS_SITE_LANGUAGE') ? strtolower((string)SETTINGS_SITE_LANGUAGE) : '';
  if ($lang == 'ua') {
   $lang = 'uk';
  }
  $prefix = ROOT . 'languages/' . $this->name . '_';
  if ($lang != '' && file_exists($prefix . $lang . '.php')) {
   include_once($prefix . $lang . '.php');
  }
  if (file_exists($prefix . 'default.php')) {
   include_once($prefix . 'default.php');
  }
}
/**
* Localized module text with English fallback.
*
* @access public
*/
function t($key, $default = '') {
  $this->loadLanguage();
  $name = 'LANG_' . $key;
  return defined($name) ? constant($name) : $default;
}
/**
* saveParams
*
* Saving module parameters
*
* @access public
*/
function saveParams($data=0) {
 $p=array();
 if (IsSet($this->id)) {
  $p["id"]=$this->id;
 }
 if (IsSet($this->view_mode)) {
  $p["view_mode"]=$this->view_mode;
 }
 if (IsSet($this->edit_mode)) {
  $p["edit_mode"]=$this->edit_mode;
 }
 if (IsSet($this->tab)) {
  $p["tab"]=$this->tab;
 }
 return parent::saveParams($p);
}
/**
* getParams
*
* Getting module parameters from query string
*
* @access public
*/
function getParams() {
  global $id;
  global $mode;
  global $view_mode;
  global $edit_mode;
  global $tab;
  if (isset($id)) {
   $this->id=$id;
  }
  if (isset($mode)) {
   $this->mode=$mode;
  }
  if (isset($view_mode)) {
   $this->view_mode=$view_mode;
  }
  if (isset($edit_mode)) {
   $this->edit_mode=$edit_mode;
  }
  if (isset($tab)) {
   $this->tab=$tab;
  }
}
/**
* Run
*
* Description
*
* @access public
*/
function run() {
 global $session;
  $out=array();

  if ($this->mobile) {
   $out['MOBILE']=1;
  }

  if ($this->action=='admin') {
   $this->admin($out);
  } else {
   $this->usual($out);
  }
  if (IsSet($this->owner->action)) {
   $out['PARENT_ACTION']=$this->owner->action;
  }
  if (IsSet($this->owner->name)) {
   $out['PARENT_NAME']=$this->owner->name;
  }
  $out['VIEW_MODE']=$this->view_mode;
  $out['EDIT_MODE']=$this->edit_mode;
  $out['MODE']=$this->mode;
  $out['ACTION']=$this->action;
  $out['TAB']=$this->tab;
  if ($this->single_rec) {
   $out['SINGLE_REC']=1;
  }
  $this->data=$out;
  $p=new parser(DIR_TEMPLATES.$this->name."/".$this->name.".html", $this->data, $this);
  $this->result=$p->result;
}
/**
* BackEnd
*
* Module backend
*
* @access public
*/
function admin(&$out) {
 if (isset($this->data_source) && !$_GET['data_source'] && !$_POST['data_source']) {
  $out['SET_DATASOURCE']=1;
 }
 if ($this->data_source=='webvars' || $this->data_source=='') {

  if ($this->view_mode=='checkall') {
   $this->checkAllVars(1);
   $this->redirect("?");
  }

  if ($this->view_mode=='' || $this->view_mode=='search_webvars') {
   $this->search_webvars($out);
  }
  if ($this->view_mode=='edit_webvars') {
   $this->edit_webvars($out, $this->id);
  }

  if ($this->view_mode=='clone') {
   $this->clone_webvar($this->id);
  }

  if ($this->view_mode=='delete_webvars') {
   $this->delete_webvars($this->id);
   $this->redirect("?");
  }
 }
}

/**
* Title
*
* Description
*
* @access public
*/
 function clone_webvar($id) {
  $rec=SQLSelectOne("SELECT * FROM webvars WHERE ID='".(int)$id."'");
  $rec['TITLE'].=' (copy)';
  unset($rec['ID']);
  $rec['LOG']='';
  $rec['LATEST_VALUE']='';
  $rec['ID']=SQLInsert('webvars', $rec);
  $this->redirect("?view_mode=edit_webvars&id=".$rec['ID']);
 }

/**
* FrontEnd
*
* Module frontend
*
* @access public
*/
function usual(&$out) {
 $this->admin($out);
}
/**
* webvars search
*
* @access public
*/
 function search_webvars(&$out) {
  require(DIR_MODULES.$this->name.'/webvars_search.inc.php');
 }
/**
* webvars edit/add
*
* @access public
*/
 function edit_webvars(&$out, $id) {
  require(DIR_MODULES.$this->name.'/webvars_edit.inc.php');
 }
/**
* webvars delete record
*
* @access public
*/
 function delete_webvars($id) {
  $rec=SQLSelectOne("SELECT * FROM webvars WHERE ID='$id'");
  // some action for related tables
  SQLExec("DELETE FROM webvars WHERE ID='".$rec['ID']."'");
 }

/**
* Title
*
* Description
*
* @access public
*/
 function checkAllVars($force=0) {
	if ($force) {
		$pings=SQLSelect("SELECT * FROM webvars WHERE 1");
	} else {
		$pings=SQLSelect("SELECT * FROM webvars WHERE CHECK_NEXT<=NOW()");
	}
  
	$total=count($pings);
	for($i=0;$i<$total;$i++) {
		$host=$pings[$i];
		if (!$force) {
			echo date('H:i:s').' '.sprintf($this->t('WEBVARS_LOG_CHECKING', 'Checking webvar: %s'), processTitle($host['HOSTNAME']))."\n";
		}
		if (!$host['HOSTNAME']) continue;

		$online_interval=$host['ONLINE_INTERVAL'];
		if (!$online_interval) $online_interval=60;
		
		$host['CHECK_NEXT'] = date('Y-m-d H:i:s', time()+$online_interval);
		SQLUpdate('webvars', $host);

		$old_status = $host['LATEST_VALUE'];
		if ($host['AUTH'] && $host['USERNAME']) {
			$content=getURL(processTitle($host['HOSTNAME']), $host['ONLINE_INTERVAL'], $host['USERNAME'], $host['PASSWORD']);
		} else {
			$content=getURL(processTitle($host['HOSTNAME']), $host['ONLINE_INTERVAL']);
		}

		if ($host['ENCODING']!='') {
			$content=iconv($host['ENCODING'], "UTF-8", $content);
		}

		$ok=1;
		$new_status='';
		if ($host['SEARCH_PATTERN']) {
			if (preg_match('/'.$host['SEARCH_PATTERN'].'/is', $content, $m)) {
				$total1=count($m);
				for($i1=1;$i1<$total1;$i1++) {
					$new_status.=$m[$i1];
				}
			} else {
				$ok=0;
			}
		} else {
			$new_status = $content;
		}
		
		if($host['DELHTML'] == 1) {
			$new_status = html_entity_decode(strip_tags($new_status));
		}
		
		
		if ($host['CHECK_PATTERN'] && !preg_match('/'.$host['CHECK_PATTERN'].'/is', $new_status)) {
			$ok=0; 
		}

		if (strlen($new_status)>50*1024) {
			$new_status=substr($new_status, 0, 50*1024);
		}

		if (!$ok) {
			$host['LOG'] = date('Y-m-d H:i:s').' → INCORRECT VALUE: 
'.$new_status."\n".$host['LOG'];
			$tmp=explode("\n", $host['LOG']);
			$total=count($tmp);
			if ($total>50) {
				$tmp=array_slice($tmp, 0, 50);
				if($host['DELHTML'] == 1) $tmp = strip_tags($tmp);
				$host['LOG'] = implode("\n", $tmp);
			}
			
			SQLUpdate('webvars', $host);
			continue;
		}


		$host['CHECK_LATEST']=date('Y-m-d H:i:s');
		$host['CHECK_NEXT']=date('Y-m-d H:i:s', time()+$online_interval);

		if ($old_status!=$new_status) {
			$host['LOG'] = date('Y-m-d H:i:s').' → NEW VALUE: 
'.$new_status."\n".$host['LOG'];
			$tmp=explode("\n", $host['LOG']);
			$total=count($tmp);
			if ($total>50) {
				$tmp=array_slice($tmp, 0, 50);
				$host['LOG'] = implode("\n", $tmp);
			}
		}

		$host['LATEST_VALUE'] = $new_status;
		SQLUpdate('webvars', $host);

		if ($host['LINKED_OBJECT']!='' && $host['LINKED_PROPERTY']!='') {
			setGlobal($host['LINKED_OBJECT'].'.'.$host['LINKED_PROPERTY'],$new_status);
		}

		if ($old_status!=$new_status && $old_status!='') {

			$params=array('VALUE'=>$new_status);
			// do some status change actions
			$run_script_id=0;
			$run_code='';
			 // got online
			 if ($host['SCRIPT_ID']) {
			  $run_script_id=$host['SCRIPT_ID'];
			 } elseif ($host['CODE']) {
			  $run_code=$host['CODE'];
			 }

			if ($run_script_id) {
			 //run script
			 runScriptSafe($run_script_id, $params);
			} elseif ($run_code) {
			 //run code
				  try {
				   $code=$run_code;
				   $success=eval($code);
				   if ($success===false) {
					$error_message = sprintf($this->t('WEBVARS_LOG_CODE_ERROR', 'Error in webvar code: %s'), $code);
					DebMes($error_message);
					registerError('webvars', $error_message);
				   }
				  } catch(Exception $e){
				   $error_message = sprintf($this->t('WEBVARS_LOG_EXCEPTION', 'Error: exception %s, %s.'), get_class($e), $e->getMessage());
				   DebMes($error_message);
				   registerError('webvars', $error_message);
				  }

			}
		}
	} 
 }

/**
* Install
*
* Module installation routine
*
* @access private
*/
 function install($data='') {
  parent::install();
 }
/**
* Uninstall
*
* Module uninstall routine
*
* @access public
*/
 function uninstall() {
   SQLDropTable('webvars');
  parent::uninstall();
 }
/**
* dbInstall
*
* Database installation routine
*
* @access private
*/
 function dbInstall($data) {
/*
webvars - webvars
*/
  $data = <<<EOD
 webvars: ID int(10) unsigned NOT NULL auto_increment
 webvars: TITLE varchar(255) NOT NULL DEFAULT ''
 webvars: HOSTNAME varchar(255) NOT NULL DEFAULT ''
 webvars: TYPE int(30) NOT NULL DEFAULT '0'
 webvars: SEARCH_PATTERN varchar(255) NOT NULL DEFAULT ''
 webvars: DELHTML int(3) NOT NULL DEFAULT '0'
 webvars: CHECK_PATTERN varchar(255) NOT NULL DEFAULT ''
 webvars: LATEST_VALUE text
 webvars: CHECK_LATEST datetime
 webvars: CHECK_NEXT datetime
 webvars: SCRIPT_ID int(10) NOT NULL DEFAULT '0'
 webvars: ONLINE_INTERVAL int(10) NOT NULL DEFAULT '0'
 webvars: LINKED_OBJECT varchar(255) NOT NULL DEFAULT ''
 webvars: LINKED_PROPERTY varchar(255) NOT NULL DEFAULT ''
 webvars: ENCODING varchar(50) NOT NULL DEFAULT ''
 webvars: AUTH int(3) NOT NULL DEFAULT '0'
 webvars: USERNAME varchar(100) NOT NULL DEFAULT ''
 webvars: PASSWORD varchar(100) NOT NULL DEFAULT ''
 webvars: CODE text
 webvars: LOG text
EOD;
  parent::dbInstall($data);
 }
// --------------------------------------------------------------------
}
/*
*
* TW9kdWxlIGNyZWF0ZWQgSmFuIDA2LCAyMDExIHVzaW5nIFNlcmdlIEouIHdpemFyZCAoQWN0aXZlVW5pdCBJbmMgd3d3LmFjdGl2ZXVuaXQuY29tKQ==
*
*/
?>
