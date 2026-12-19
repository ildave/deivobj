<?php
//singleton
class ParametriManager{
    private $parametri;
    private static $instance = NULL;

    private function __construct() {
        $this->parametri = parse_ini_file("../config/config.ini");
    }
	
    static public function get() { //l'unico modo per ottenere l'unica istanza possibile di ParametriManager e' usare ParametriManager::get()
        if (self::$instance == NULL)
            self::$instance = new ParametriManager();
        return self::$instance;
    }
	
    public function getValue($par) {
            return $this->parametri[$par];
    }
    
    public function printAll() {
    	Utils::debugArray($this->parametri);
    }
}
?>
