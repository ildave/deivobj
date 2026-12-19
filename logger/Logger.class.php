<?php
class Logger extends AbstractLogger{
	private $fp;
	
	public function __construct($file) {
		$parametri = ParametriManager::get();
        $maxSize = $parametri->getValue("max_log_size");
        if (filesize($file) > $maxSize) {
            FileRotator::rotateFiles($file);
        }
		$this->fp = fopen($file, 'a+');
	}
	
	public function __destruct() {
		fclose($this->fp);
	}
	
	public function log($s) {
		fwrite($this->fp, date("d-m-Y H:i:s: ").$s."\n");
	}

    public function error($s) {
        $this->log("[ERROR] ".$s);
    }

    public function info($s) {
        $this->log(" [INFO] ".$s);
    }

    public function debug($s) {
        $this->log("[DEBUG] ".$s);
    }
}
?>