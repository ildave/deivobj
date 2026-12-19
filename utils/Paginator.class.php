<?php
class Paginator {
	public $tot;
	public $current;
	public $link;
	public $delta;
	
	/**
	 * Costruttore
	 * @param $t: il numero totale di pagine
	 * @param $c: la pagina corrente
	 * @param $l: il link a cui far puntare le pagine
	 * @param $d: il delta da usare per sapere quante pagine prima e dopo mostrare, default 4
	 */
	public function __construct($t, $c, $l, $d=40) {
		$this->tot = $t;
		$this->current = $c;
		$this->link = $l;
		$this->delta = $d;
	}
	
	/**
	 * Restituisce la rappresentazione html del paginatore
	 */
	public function render() {
		if ($this->tot > 1) {
			$from = $this->current - $this->delta;
			if ($from < 1)
				$from = 1;
			$to = $this->current + $this->delta;
			if ($to > $this->tot)
				$to = $this->tot;
			$out = "Pagine ({$this->tot}): ";
			if ($from > 1)
				$out .=  "<a href=\"{$this->link}&pag=".($this->current - 1)."\">&lt;&lt;</a> ";
			for ($i = $from; $i <= $to; $i++) {
				if ($i != $this->current)
					$out .= "<a href=\"{$this->link}&pag={$i}\">{$i}</a> ";
				else
					$out .=  "[{$i}] ";
			}
			if ($to < $this->tot)
				$out .=  "<a href=\"{$this->link}&pag=".($this->current + 1)."\">&gt;&gt;</a> ";
			return $out;
		}
		else {
			return "";
		}
	}
}
?>