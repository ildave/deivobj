<?php
class SelectField extends BaseField {
	private $disabled;
	private $readonly;
	private $size;
	private $multiple;
	private $choices;
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo
	 * @param $choices: un array di coppie 'val'-'label' che contiene i valori con cui caricare la select
	 * @param $c: la classe css del campo
	 * @param $l: il nome descrittivo del campo
	 * @param $dis: disabled, booleano
	 * @param $ro: readonly, booleano
	 * @param $s: la size del campo
	 * @param $m: multiple, booleano
	 */
	public function __construct($n, $v="", $choices, $c="", $l="", $dis="", $ro="", $s="", $m="", $required=false) {
		parent::__construct($n, $v, $c, $l, $required);
		if ($dis === true)
			$this->disabled = $dis;
		else
			$this->disabled = false;
		if ($ro === true)
			$this->readonly = $ro;
		else
			$this->readonly = false;
		$this->size = $s;
		if ($m === true)
			$this->multiple = $m;
		else
			$this->multiple = false;
		$this->choices = $choices;
		if ($this->multiple)
			$this->nome .= "[]";
		$this->createWidget();
	}
	
	/**
	 * Crea l'html del campo
	 *
	 */
	public function createWidget() {
		$this->widget = "<select class=\"{$this->classe}\" name=\"{$this->nome}\" id=\"{$this->id}\"";
		if ($this->disabled)
			$this->widget .= " disabled=\"disabled\"";
		if ($this->readonly)
			$this->widget .= " readonly=\"readonly\"";
		if ($this->size != "")
			$this->widget .= " size=\"{$this->size}\"";
		if ($this->multiple)
			$this->widget .= " multiple=\"multiple\"";
		$this->widget .= ">";
		$this->widget .= "<option value=\"\">Selezionare:</option>";
		if (is_array($this->choices)) {
			for ($i = 0; $i < count($this->choices); $i++) {
				$this->widget .= "<option value=\"{$this->choices[$i]['val']}\"";
				if ($this->valore == $this->choices[$i]['val'])
					$this->widget .= " selected";
				$this->widget .=">{$this->choices[$i]['label']}</option>";
			}
		}
		//elseif ($this->choices instanceof MySQLCursor) {
		else {
			while ($data = $this->choices->fetch()) {
				$this->widget .= "<option value=\"{$data['id']}\"";
				if ($this->valore == $data['id'])
					$this->widget .= " selected";
				$this->widget .=">{$data['__campo']}</option>";
			}
		}
		$this->widget .= "</select>";
                if ($this->postLabel != "") {
                    $this->widget .= " {$this->postLabel}";
                }
	}
	
	public function getLabeledWidget() {
		return $this->label.": ".$this->widget;
	}
	
}
?>