<?php
class DateField extends BaseField {
	private $giorno; //SelectField
	private $mese; //SelectField
	private $anno; //SelectField
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo, in formato "aaaa-mm-gg", verrà usato per creare le tre variabili di tipo SelectField
	 * @param $c: la classe css del campo
	 * @param $l: il nome descrittivo del campo
	 * @param $dis: disabled, booleano
	 * @param $ro: readonly, booleano
	 * @param $s: la size del campo
	 * @param $m: multiple, booleano
	 */
	public function __construct($n, $v="", $c="", $l="", $dis="", $ro="", $s="", $m="", $required=false) {
		$this->nome = $n;
		$this->valore = $v;
		$this->required = $required;
		if ($l != "")
			$this->label = $l;
		else
			$this->label = ucfirst($n);
			
		if ($v != "")
			$ladata = explode("-", $v);
		else
			$ladata = array("", "", "");
		
		$choices = array();
		$k = 0;
		for ($i = 2000; $i <= date("Y") + 10; $i++) {
			if ($i < 10) {
				$choices[$k]['val'] = "0".$i;
				$choices[$k]['label'] = "0".$i;
			}
			else {
				$choices[$k]['val'] = $i;
				$choices[$k]['label'] = $i;
			}
			$k++;
		}
		$this->anno = new SelectField($n."[]", $ladata[0], $choices, $c, "Anno", $dis, $ro, $s, $m, $required);
		
		$choices = array();
		$k = 0;
		for ($i = 1; $i <= 12; $i++) {
			if ($i < 10) {
				$choices[$k]['val'] = "0".$i;
				$choices[$k]['label'] = "0".$i;
			}
			else {
				$choices[$k]['val'] = $i;
				$choices[$k]['label'] = $i;
			}
			$k++;
		}
		$this->mese = new SelectField($n."[]", $ladata[1], $choices, $c, "Mese", $dis, $ro, $s, $m, $required);
		
		$k = 0;
		for ($i = 1; $i <= 31; $i++) {
			if ($i < 10) {
				$choices[$k]['val'] = "0".$i;
				$choices[$k]['label'] = "0".$i;
			}
			else {
				$choices[$k]['val'] = $i;
				$choices[$k]['label'] = $i;
			}
			$k++;
		}
		$this->giorno = new SelectField($n."[]", $ladata[2], $choices, $c, "Giorno", $dis, $ro, $s, $m, $required);	
	}
	
	/**
	 * Restituisce la rappresentazione com stringa html del campo
	 *
	 * @return $out: la stringa html
	 */
	public function render() {
		$out = "";
		$out .= $this->giorno->render();
		$out .= $this->mese->render();
		$out .= $this->anno->render();
		return $out;
	}
	
	public function toTable() {
		$out = "<td valign=\"top\" align=\"right\" class=\"fieldlabel\">{$this->label}:</td>";
		$out .= "<td>";
		$out .= $this->giorno->getLabeledWidget();
		$out .= $this->mese->getLabeledWidget();
		$out .= $this->anno->getLabeledWidget();
		$out .= "</td>";
		return $out;
	}
	
	public function getLabeledWidget() {
		$out = "";
		$out .= $this->giorno->label.": ".$this->giorno->widget;
		$out .= " ".$this->mese->label.": ".$this->mese->widget;
		$out .= " ".$this->anno->label.": ". $this->anno->widget;
		return $out;
	}
	
	/**
	 * setta il valore del campo
	 * @param $v: il valore
	 */
	public function setValore($v) {
		$this->valore = $v;
		if ($v != "")
			$ladata = explode("-", $v);
		else
			$ladata = array("", "", "");
		$this->giorno->setValore($ladata[2]);
		$this->mese->setValore($ladata[1]);
		$this->anno->setValore($ladata[0]);
	}
	
	public function setId($idgiorno, $idmese, $idanno) {
		if ($idgiorno != "")
			$this->giorno->setId($idgiorno);
		if ($idmese != "")
			$this->mese->setId($idmese);
		if ($idanno != "")
			$this->anno->setId($idanno);
	}
	
	public function setLabel($label) {
		$this->label = $label;
	}
}
?>