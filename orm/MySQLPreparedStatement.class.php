<?php
class MySQLPreparedStatement {
    private $conn;
    private $stm;
    private $results;
    private $binds;

    public function __construct(MySQLi $conn) {
        $this->conn = $conn;
        $this->results = array();
        $this->binds = array();
    }

    public function prepare($sql, array $params) {
        $logger = LoggerFactory::getSqlLogger();
        $logger->log("Prepared statement");
        $logger->log($sql."\n");
        $logger->log(implode(" - ", $params)."\n");
        $toLog = "[".$_SERVER['PHP_SELF']."].\n";
        $bt = debug_backtrace();
        foreach($bt as $b)
        	$toLog .= " - ".$b['class'].$b['type'].$b['function']."\n";
        $logger->log($toLog);
        if ($this->stm = $this->conn->prepare($sql)) {
        	$logger->log("prepare() successful");
            $type = "";
            $logger->log("Number of params: ".count($params));
            foreach($params as $p) {
                if (is_float($p) || is_double($p)) {
                    $type .= "d";
                }
                else {
                    $type .= "s";
                }
            }
            $logger->log("{$type} " .strlen($type));
            if (count($params) > 0) {
            	array_unshift($params, $type);
            	$tmp = array();
        		foreach($params as $key => $value) {
        			$tmp[$key] = &$params[$key];
        		}
        		$logger->log("tmp size: ".count($tmp));
                $callResult = call_user_func_array(array($this->stm, "bind_param"), $params);
                $logger->Log("out: {$callResult}");
        		
        		//call_user_func_array(array($this->stm, "bind_param"), array_merge(array($type), $params));
            }
            
            $out = $this->stm->execute();
            if (!$out) {
            	$errorLogger = LoggerFactory::getErrorLogger();
            	$errorLogger->log("Query FAILURE");
            	$errorLogger->log($this->stm->error);
            }
            $this->stm->store_result();

            $meta = $this->stm->result_metadata();

            if ($meta) {
                $meta = $this->stm->result_metadata();

                $this->binds = array();
                while ($col = $meta->fetch_field()) {
                    $this->binds[] = &$this->results[$col->name];
                }

                call_user_func_array(array($this->stm, "bind_result"), $this->binds);
                $meta->close();
            }
        }
        else {
            $errorLogger = LoggerFactory::getSqlErrorLogger();
            $errorLogger->error($sql)."\n";
            $errorLogger->error(implode(" - ", $params))."\n";
            $toLog = "[".$_SERVER['PHP_SELF']."].\n";
            $bt = debug_backtrace();
            foreach($bt as $b)
            $toLog .= " - ".$b['class'].$b['type'].$b['function']."\n";
            $errorLogger->error($toLog);
            die("Errore MySQL: ".$this->conn->error." - ".$this->conn->errno);
        }
    }

    public function fetch() {
        return $this->stm->fetch();
    }

    public function close() {
        $this->stm->free_result();
        $this->stm->close();
    }

    public function getResults() {
        return $this->results;
    }

    public function getId() {
        return $this->conn->insert_id;
    }

    public function getNumberOfRecords() {
        return $this->stm->num_rows();
    }

    public function  __destruct() {
        $this->close();
    }

}

?>
