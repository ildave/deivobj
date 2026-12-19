<?php
class MySQLCursor {
	private $conn;
	private $result;
	private $rs;
	private $debug;

	public function __construct($c, $debug=false) {
		$this->conn = $c;
		$this->debug = $debug;
	}

	public function execute($sql) {
            $logger = LoggerFactory::getSqlLogger();
            $toLog = $sql."\n"."- [".$_SERVER['PHP_SELF']."].\n";
            $bt = debug_backtrace();
            foreach($bt as $b)
            $toLog .= " - ".$b['class'].$b['type'].$b['function']."\n";
            $logger->log($toLog);
            if ($this->result = $this->conn->query($sql))
                    return true;
            else {
                $logger = LoggerFactory::getErrorLogger();
                $logger->error($sql);
                $toLog = $sql."\n"." - [".$_SERVER['PHP_SELF']."].\n";
                $bt = debug_backtrace();
                foreach($bt as $b)
                $toLog .= " - ".$b['class'].$b['type'].$b['function']."\n";
                $logger->error($toLog);
                die("Errore MySQL: ".$this->conn->error."<br>Query:<br><kbd>{$sql}</kbd>");
            }
	}

	public function fetch($c="") {
		$this->rs = $this->result->fetch_assoc();
		if ($c == "")
			return $this->rs;
		else
			return stripslashes($this->rs[$c]);
	}

	public function getNumberOfRecords() {
		return mysqli_num_rows($this->result);
	}

	public function getId() {
		return $this->conn->insert_id;
	}
}
?>