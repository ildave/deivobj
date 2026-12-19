<?php
class HiddenField extends TextField {
	private $disabled;
	private $readonly;
	private $size;
	private $maxlength;
	private $description;
	
	public function __construct($n, $v="", $c="", $l="", $dis="", $ro="", $s="", $ml="", $required=false, $d="") {
		parent::__construct($n, $v, $c, $l, $dis, $ro, $s, $ml, $required);
		$this->description = $d;
		$this->createWidget();
	}
	
	/**
	 * Crea l'html del campo
	 *
	 */
	public function createWidget() {
		$this->widget = "<input type=\"hidden\" class=\"{$this->classe}\" name=\"{$this->nome}\" id=\"{$this->id}\" value=\"{$this->valore}\"";
		if ($this->disabled)
			$this->widget .= " disabled=\"disabled\"";
		if ($this->readonly)
			$this->widget .= " readonly=\"readonly\"";
		if ($this->size != "")
			$this->widget .= " size=\"{$this->size}\"";
		if ($this->maxlength != "")
			$this->widget .= " maxlength=\"{$this->maxlength}\"";
		$this->widget .= " />";
        $this->widget .= $this->description;		
	}
	
	/**
	 * Restituisce la rappresentazione com stringa html del campo
	 *
	 * @return $out: la stringa html
	 */
	public function render() {
		return $this->widget;
	}
	
	public function toTable() {
		if ($this->description == "")
    		return "<td>".$this->widget."</td>";
    	else {
    		$this->createWidget();
	        $out = "";
	        $out .= "<td align=\"right\" valign=\"top\">{$this->label}:</td>";          
	        $out .= "<td>".$this->widget."</td>";
	        return $out;
    	}
	}
}
?>