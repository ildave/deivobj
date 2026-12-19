<?php
/**
 * Classe Session.
 * Implementa le variabili di sessione su DB, usando solo un cookie per memorizzare un sessionid univoco.
 * occorre una tabella con tre campi: sessioid (char(32)), vars(text) e scadenza(timestamp)
 *
  CREATE TABLE IF NOT EXISTS `sessions` (
  `sessionid` char(32) NOT NULL,
  `vars` text NOT NULL,
  `scadenza` int(11) NOT NULL,
  PRIMARY KEY (`sessionid`)
  )
 */
class Session {
	public $sessionid;
	private $vars;
	private $__modified;
	private $__durata;

	public function __construct() {
		$parameters = ParametriManager::get();
		$cookie_name = $parameters->getValue("session_cookie_name");
		$this->__modified = false;
		$this->__durata = 24*60*60; //di default un giorno
		if (!isset($_COOKIE[$cookie_name])) {
			$this->vars = array();
			$this->sessionid = $this->generateSessionId();
			$dbconn = DB::get();
			$c = $dbconn->getCursor();
			$sum = $this->__durata + time();
			$sql = "insert into sessions(sessionid, vars, scadenza) values('{$this->sessionid}', '".base64_encode(serialize($this->vars))."', {$sum})";
			$c->execute($sql);
		}
		else {
			$dbconn = DB::get();
			$c = $dbconn->getCursor();
			$sql = "select * from sessions where sessionid = '{$_COOKIE[$cookie_name]}' and scadenza >= unix_timestamp()";
			$c->execute($sql);
			if ($c->getNumberOfRecords() != 1) {
				$this->vars = array();
				$this->sessionid = $this->generateSessionId();
				$c2 = $dbconn->getCursor();
				$sum = $this->__durata + time();
				$sql = "insert into sessions(sessionid, vars, scadenza) values('{$this->sessionid}', '".base64_encode(serialize($this->vars))."', {$sum})";
				$c2->execute($sql);
			}
			else {
				$data = $c->fetch();
				$this->sessionid = $_COOKIE[$cookie_name];
				$this->vars = unserialize(base64_decode($data['vars']));
			}
		}
		setcookie($cookie_name, $this->sessionid, time()+$this->__durata, "/");
	}

	public function setValue($nome, $valore) {
		$this->vars[$nome] = $valore;
		$this->__modified = true;
	}

	public function getValue($nome) {
		if (isset($this->vars[$nome])) {
			return $this->vars[$nome];
		}
		else {
			return NULL;
		}
	}

	public function setDurata($sec) {
		$this->__durata = $sec;
		$this->__modified = true;
	}

	private function save() {
		$dbconn = DB::get();
		$c = $dbconn->getCursor();
		$sum = $this->__durata + time();
		$sql = "update sessions set vars = '".base64_encode(serialize($this->vars))."', scadenza = '{$sum}' where sessionid = '{$this->sessionid}'";
		$c->execute($sql);
	}

	public function destroy() {
		$this->vars = array();
		$this->__modified = true;
	}

	public function generateSessionId() {
		$randomstring = "";
		$randomstring .= chr(rand(97, 122));
		$randomstring .= chr(rand(97, 122));
		$randomstring .= md5(time());
		$randomstring .= chr(rand(97, 122));
		$randomstring .= chr(rand(97, 122));
		return md5($randomstring);
	}

	public function __destruct() {
		if ($this->__modified) {
			$this->save();
		}
	}
}
?>