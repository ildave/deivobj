<?php
class DatetimeField extends BaseField {
	private $data; //DateField
	private $ora; //TimeField
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo, in formato "aaaa-mm-gg hh:mm:ss", verrà usato per creare le due variabili di tipo DateField e TimeField
	 * @param $c: la classe css del campo
	 * @param $l: il nome descrittivo del campo
	 * @param $dis: disabled, booleano
	 * @param $ro: readonly, booleano
	 * @param $s: la size del campo
	 * @param $m: multiple, booleano
	 */
	public function __construct($n, $v, $c="", $l="", $dis="", $ro="", $s="", $m="", $required=false) {
		$this->nome = $n;
		$this->valore = $v;
		$this->required = $required;
		if ($l != "")
			$this->label = $l;
		else
			$this->label = ucfirst($n);
		if ($v != "")	
			$dataora = explode(" ", $v);
		else
			$dataora = array("", "");
		
		$this->data = new DateField($n, $dataora[0], $c="", $l="", $dis="", $ro="", $s="", $m="", $required);
		$this->ora = new TimeField($n, $dataora[1], $c="", $l="", $dis="", $ro="", $s="", $m="", $required);
	}
	
	/**
	 * Restituisce la rappresentazione com stringa html del campo
	 *
	 * @return $out: la stringa html
	 */
	public function render() {
		$out = "";
		$out .= $this->ora->render();
		$out .= $this->data->render();
		return $out;
	}
	
	public function toTable() {
		$out = "<td valign=\"top\" align=\"right\">{$this->label}:</td>";
		$out .= "<td>";
		$out .= $this->ora->getLabeledWidget();
		$out .= " ".$this->data->getLabeledWidget();
		$out .= "</td>";
		return $out;
	}
	
	/**
	 * setta il valore del campo
	 * @param $v: il valore
	 */
	public function setValore($v) {
		$this->valore = $v;
		if ($v != "")	
			$dataora = explode(" ", $v);
		else
			$dataora = array("", "");
		$this->data->setValore($dataora[0]);
		$this->ora->setValore($dataora[1]);
	}
	
	/**
	 * 
	 * 
	 * @param unknown_type $idora
	 * @param unknown_type $idminuto
	 * @param unknown_type $idsecondo
	 * @param unknown_type $idgiorno
	 * @param unknown_type $idmese
	 * @param unknown_type $idanno
	 */
	public function setId($idora, $idminuto, $idsecondo, $idgiorno, $idmese, $idanno) {
		$this->data->setId($idgiorno, $idmese, $idanno);
		$this->ora->setId($idsecondo, $idminuto, $idora);
	}
	
	/**
	 * 
	 * 
	 */
	public function createWidget(){
		// method stub 
	}
	
}
?>