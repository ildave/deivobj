<?php
class Thumbnail {
	public $source;
	public $width;
	public $height;
	public $img;

	/**
	 *  Costruttore
	 * @param: $src: l'immagine di cui si vuole la thumbnail
	 * @param: $h: l'altezza della thumbnail in pixel, la larghezza verra' calcolata in proporzione
	 * @param: $w: la larghezza della thumbnail in pixel, l'altezza verra' calcolata in proporzione
	 */
	public function __construct($src, $w, $h) {
		$this->source = $src;
		$this->height = $h;
		$this->width = $w;

		$this->create();
	}

	/**
	 *  Crea la thumbnail dell'immagine in $this->source
	 */
	private function create() {
		$size = getimagesize($this->source);
		if (!$size)
		    die("getimagesize");
		$x = $size[0];
		$y = $size[1];
		$ratio1 = $x / $this->width;
		$ratio2 = $y / $this->height;
		if ($ratio1 > $ratio2)
		    $ratio = $ratio1;
		else
		    $ratio = $ratio2;
		$this->height = $y / $ratio;
		$img = imagecreatefromjpeg($this->source)
		    or die("imagecreatefromjpeg");
		$this->img = imagecreatetruecolor($this->width, $this->height)
		    or die("imagecreate");
		imagecopyresampled($this->img, $img, 0, 0, 0, 0, $this->width, $this->height, $x, $y)
		    or die("imagecopy");
	}

	/**
	 * Mostra la thumbnail, mandando gli header corretti
	 */
	public function display() {
		header("Content-type: image/jpeg");
		header("Content-Disposition: inline; filename=thumb.jpg");
		if (!imagejpeg($this->img))
		    die("Errore nella visualizzazione");
	}

	/**
	 * Salva su disco la thumbnail
	 * @param $path: il path dove salvare la thumbanail, compreso il nome del file
	 */
	public function save($path) {
		$nome = explode(".", $path);
		$nomefinale = $nome[0]."_{$this->width}x{$this->height}.".$nome[1];
		if (!imagejpeg($this->img, $path))
		    die("Errore nel salvataggio");
	}
}
?>