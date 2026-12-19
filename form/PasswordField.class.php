<?php
class PasswordField extends TextField{
	private $disabled;
	private $readonly;
	private $size;
	private $maxlength;
	
	public function __construct($n, $v="", $c="", $l="", $dis="", $ro="", $s="", $ml="", $required=false) {
		parent::__construct($n, $v, $c, $l, $dis, $ro, $s, $ml, $required);
		$this->createWidget();
	}
	
	/**
	 * Crea l'html del campo
	 *
	 */
	public function createWidget() {
		$this->widget = "<input type=\"password\" class=\"{$this->classe}\" name=\"{$this->nome}\" id=\"{$this->id}\" value=\"{$this->valore}\"";
		if ($this->disabled)
			$this->widget .= " disabled=\"disabled\"";
		if ($this->readonly)
			$this->widget .= " readonly=\"readonly\"";
		if ($this->size != "")
			$this->widget .= " size=\"{$this->size}\"";
		if ($this->maxlength != "")
			$this->widget .= " maxlength=\"{$this->maxlength}\"";
		$this->widget .= " />";
	}
	
}
?>