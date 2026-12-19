<?php
//singleton
class DB {
    private $user;
    private $password;
    private $host;
    private $dbname;
    private $conn;
    private $type;
    private static $instance = NULL;

    private function __construct() { //costruttore privato
        $parametri = ParametriManager::get();
        $this->user = $parametri->getValue("db_user");
        $this->password = $parametri->getValue("db_password");
        $this->host = $parametri->getValue("db_host");
        $this->dbname = $parametri->getValue("db_name");
        $this->type = $parametri->getValue("db_type");
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            $logger = LoggerFactory::getErrorLogger();
            $logger->error("Impossibile connettersi al db:\n".$this->conn->connect_errno."\n".$this->conn->connect_error);
            die("Impossibile connettersi al db");
        }
        if (!$this->conn->query("set names 'utf8'")) {
            $logger = LoggerFactory::getErrorLogger();
            $logger->error("Impossibile selezionare il charset corretto:\n".$this->conn->errno()."\n".$this->conn->error);
            die("Impossibile selezionare il charset corretto");
        }
    }

    static public function get() { //l'unico modo per ottenere l'unica istanza possibile di DB e' usare DB::get()
            if (self::$instance == NULL)
                    self::$instance = new DB();
            return self::$instance;
    }

    public function getCursor($debug=false) {
            if ($this->type == "MYSQL") {
                    return new MySQLCursor($this->conn, $debug);
                    //return new MySQLPreparedStatement($this->conn);
            }
            elseif ($this->type == "POSTGRESQL") {
                    return new PostgreSQLCursor($this->conn, $debug);
            }
            else {
                    return NULL;
            }
    }

    public function getPreparedStatement() {
        return new MySQLPreparedStatement($this->conn);
    }

    public function __destruct() {
        $this->conn->close();
    }
}
?>