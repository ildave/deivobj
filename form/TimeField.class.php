<?php
class TimeField extends BaseField {
	private $secondo; //SelectField
	private $minuto; //SelectField
	private $ora; //SelectField
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo, in formato "hh:mm:ss", verrà usato per creare le tre variabili di tipo SelectField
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
			$lora = explode(":", $v);
		else
			$lora = array("", "", "");
		
		$choices = array();
		$k = 0;
		for ($i = 0; $i <= 23; $i++) {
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
		$this->ora = new SelectField($n."[]", $lora[0], $choices, $c, "Ora", $dis, $ro, $s, $m, $required);
		
		$choices = array();
		$k = 0;
		for ($i = 0; $i <= 59; $i++) {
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
		$this->minuto = new SelectField($n."[]", $lora[1], $choices, $c, "Minuto", $dis, $ro, $s, $m, $required);
		
		$this->secondo = new SelectField($n."[]o", $lora[2], $choices, $c, "Secondo", $dis, $ro, $s, $m, $required);
	}
	
	/**
	 * Restituisce la rappresentazione com stringa html del campo
	 *
	 * @return $out: la stringa html
	 */
	public function render() {
		$out = "";
		$out .= $this->ora->render();
		$out .= $this->minuto->render();
		$out .= $this->secondo->render();
		return $out;
	}
	
	public function toTable() {
		$out = "<td valign=\"top\" align=\"right\">{$this->label}:</td>";
		$out .= "<td>";
		$out .= $this->ora->getLabeledWidget();
		$out .= $this->minuto->getLabeledWidget();
		$out .= $this->secondo->getLabeledWidget();
		$out .= "</td>";
		return $out;
	}
	
	public function getLabeledWidget() {
		$out = "";
		$out .= " ".$this->ora->getLabeledWidget();
		$out .= " ".$this->minuto->getLabeledWidget();
		$out .= " ".$this->secondo->getLabeledWidget();
		return $out;
	}
	
	/**
	 * setta il valore del campo
	 * @param $v: il valore
	 */
	public function setValore($v) {
		$this->valore = $v;
		if ($v != "")
			$lora = explode(":", $v);
		else
			$lora = array("", "", "");
		$this->secondo->setValore($lora[2]);
		$this->minuto->setValore($lora[1]);
		$this->ora->setValore($lora[0]);
	}

	public function setId($idsecondo, $idminuto, $idora) {
		if ($idsecondo != "")
			$this->secondo->setId($idsecondo);
		if ($idminuto != "")
			$this->minuto->setId($idminuto);
		if ($idora != "")
			$this->ora->setId($idora);
	}
}
?>