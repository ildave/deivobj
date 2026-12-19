<?php
class FileField extends BaseField {
    private $disabled;
    private $readonly;
    private $size;
    private $maxlength;
    
    /**
     * @param $n: il nome del campo
     * @param $v: il valore del campo
     * @param $c: la classe css del campo
     * @param $l: il nome descrittivo del campo
     * @param $dis: disabled, booleano
     * @param $ro: readonly, booleano
     * @param $s: la size del campo
     * @param $ml: la maxlength del campo
     */
    public function __construct($n, $v="", $c="", $l="", $dis="", $ro="", $s="", $ml="", $required=false) {
        parent::__construct($n, $v, $c, $l, $required);
        if ($dis === true)
            $this->disabled = $dis;
        else
            $this->disabled = false;
        if ($ro === true)
            $this->readonly = $ro;
        else
            $this->readonly = false;
        if ($s != "")
            $this->size = $s;
        else
            $this->size = "";
        if ($ml != "")
            $this->maxlength = $ml;
        else
            $this->maxlength = "";
        $this->createWidget();
    }
    
    public function setSize($n) {
        $this->size = $n;
        $this->createWidget();
    }
    
    
    /**
     * Crea l'html del campo
     *
     */
    public function createWidget() {
        $this->widget = "<input type=\"file\" class=\"{$this->classe}\" name=\"{$this->nome}\" id=\"{$this->id}\" value=\"{$this->valore}\"";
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