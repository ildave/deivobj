<?php
abstract class AbstractLogger {
    abstract public function log($s);
    abstract public function debug($s);
    abstract public function error($s);
    abstract public function info($s);
}
?>
