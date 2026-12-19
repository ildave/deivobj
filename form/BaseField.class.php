<?php
class BaseField {
	protected $nome;
	protected $valore;
	protected $classe;
	protected $label;
	protected $widget;
	protected $required;
	protected $id;
    protected $postLabel;
	
	/**
	 * @param $n: il nome del campo
	 * @param $v: il valore del campo
	 * @param $c: la classe css del campo
	 * @param $l: il nome descrittivo del campo
	 */
	public function __construct($n, $v="", $c="", $l="", $required=false) {
		$this->nome = $n;
		$this->id = "id_{$n}";
		$this->valore = $v;
		$this->classe = $c;
		$this->required = $required;
		if ($l != "") {
			$this->label = $l;
        }
		else {
			$this->label = ucfirst($n);
            $this->label = str_replace("_", " ", $this->label);
        }
	}
	
	/**
	 * setta il valore del campo
	 * @param $v: il valore
	 */
	public function setValore($v) {
		$this->valore = $v;
		$this->createWidget();
	}
	
	public function setNome($n) {
		$this->nome = $n;
		$this->createWidget();
	}

    public function setPostLabel($l) {
    	$this->postLabel = $l;
        $this->createWidget();
    }
	
	/**
	 * restituisce il nome del campo
	 * @return $this->nome: il nome del campo
	 */
	public function getName() {
		return $this->nome;
	}
	
	/**
	 * restituisce il valore del campo
	 * @return $this->valore: il valore del campo
	 */
	public function getValore() {
		return $this->valore;
	}
	
	/**
	 * restituisce la label del campo
	 * @return $this->label: la label del campo
	 */
	public function getLabel() {
		return $this->label;
	}
	
	/**
	 * Costruisce la rappresentazione in html di un campo, con <label>
	 * @return: la rappresentazione html come stringa
	 */
	public function render() {
		$out = "<label for=\"{$this->nome}\">{$this->label}:</label>";			
		$out .= $this->widget;
		return $out;
	}
	
	/**
	 * Costruisce la rappresentazione in html di un campo, come celle di una tabella
	 * @return: la rappresentazione html come stringa
	 */
	public function toTable() {
		$this->createWidget();
		$out = "";
		$out .= "<td align=\"right\" valign=\"top\" class=\"voce\">{$this->label}:</td>";
		$out .= "<td>".$this->widget."</td>";
		return $out;
	}
	
	/**
	 * Verifica se il campo e' richiesto
	 * @return: true o false
	 */
	public function isRequired() {
		return $this->required;
	}
	
	/**
	 * Rende obbligatorio un campo
	 */
	public function setRequired() {
		$this->required = true;
	}
	
	public function setId($id) {
		$this->id = $id;
		$this->createWidget();
	}
	
	public function setLabel($label) {
		$this->label = $label;
		$this->createWidget();
	}
	
	public function setClasse($classe) {
		$this->classe = $classe;
		$this->createWidget();
	}
	
	public function getWidget() {
		return $this->widget;
	}
}
?>