<?php
class RadioField extends BaseField {
	private $disabled;
	private $readonly;
	private $choices;
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo
	 * @param $choices: un array di coppie 'val'-'label' che contiene i valori con cui caricare la select
	 * @param $c: la classe css del campo
	 * @param $l: il nome descrittivo del campo
	 * @param $dis: disabled, booleano
	 * @param $ro: readonly, booleano
	 */
	public function __construct($n, $v="", $choices, $c="", $l="", $dis="", $ro="", $required=false) {
		parent::__construct($n, $v, $c, $l, $required);
		if ($dis === true)
			$this->disabled = $dis;
		else
			$this->disabled = false;
		if ($ro === true)
			$this->readonly = $ro;
		else
			$this->readonly = false;
		$this->choices = $choices;
		$this->createWidget();
	}
	
	/**
	 * Crea l'html del campo
	 *
	 */
	public function createWidget() {
		$this->widget = "";
		for ($i = 0; $i < count($this->choices); $i++) {
			$this->widget .= "<input type=\"radio\" class=\"{$this->classe}\" name=\"{$this->nome}\" id=\"{$this->id}{$i}\" value=\"{$this->choices[$i]['val']}\"";
			if ($this->disabled)
				$this->widget .= " disabled=\"disabled\"";
			if ($this->readonly)
				$this->widget .= " readonly=\"readonly\"";
			if ($this->valore === $this->choices[$i]['val'])
				$this->widget .= " checked";
			$this->widget .= " />{$this->choices[$i]['label']}";
		}
	}
	
}
?>