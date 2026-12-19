<?php
/**
* Costruisce i logger, con i path dei file su cui scrivere presi dal file di conf
* e restituiendo NullLogger se il logging e' disabilitato
*
*/
class LoggerFactory {

    /**
     *Restituisce il logger per le query sql, se il logging e' attivo
     * @return Il Logger corretto o un NullLogger se il log e' disabilitato
     */
    public static function getSqlLogger() {
        $parametri = ParametriManager::get();
        if ($parametri->getValue("sql_debug") == 1) {
            return new Logger($parametri->getValue("log_file_sql"));
        }
        else {
            return new NullLogger();
        }

    }

    /**
     *Restituisce un logger generico, se il logging e' attivo
     * @return Il Logger corretto o un NullLogger se il log e' disabilitato
     */
    public static function getLogger() {
        $parametri = ParametriManager::get();
        if ($parametri->getValue("log_output") == 1) {
            return new Logger($parametri->getValue("log_file"));
        }
        else {
            return new NullLogger();
        }
    }

    /**
     *Restituisce il logger per gli errori critici
     * @return Logger
     */
    public static function getErrorLogger() {
        $parametri = ParametriManager::get();
        return new Logger($parametri->getValue("log_file_error"));
    }
    
public static function getSqlErrorLogger() {
        $parametri = ParametriManager::get();
        return new Logger($parametri->getValue("log_file_error_sql"));
    }
}

?>
