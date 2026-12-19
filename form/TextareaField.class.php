<?php
class TextareaField extends BaseField {
	private $disabled;
	private $readonly;
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo
	 * @param $c: la classe css del campo
	 * @param $l: il nome descrittivo del campo
	 * @param $dis: disabled, booleano
	 * @param $ro: readonly, booleano
	 */
	public function __construct($n, $v="", $c="", $l="", $dis="", $ro="", $required=false) {
		parent::__construct($n, $v, $c, $l, $required);
		if ($dis === true)
			$this->disabled = $dis;
		else
			$this->disabled = false;
		if ($ro === true)
			$this->readonly = $ro;
		else
			$this->readonly = false;
		$this->createWidget();
	}
	
	/**
	 * Crea l'html del campo
	 *
	 */
	public function createWidget() {
		$this->widget = "<textarea class=\"{$this->classe}\" name=\"{$this->nome}\" id=\"{$this->id}\"";
		if ($this->disabled)
			$this->widget .= " disabled=\"disabled\"";
		if ($this->readonly)
			$this->widget .= " readonly=\"readonly\"";
		$this->widget .= ">";
		$this->widget .= $this->valore;
		$this->widget .= "</textarea>";
	}
	
}
?>