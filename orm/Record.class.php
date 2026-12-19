<?php
/**
 * Classe base per l'ORM
 */
class Record {
    private $__where;
    private $__order;
    private $__required;
	
    public function __construct($id="") {
        $classe = new ReflectionClass(get_class($this)); //introspezione sulla classe
        $tab = $classe->getConstant("TABELLA");
        if ($id != "") {
            $dbconn = DB::get();
            $prep = $dbconn->getPreparedStatement();
            $sql = "select * from {$tab} where id = ?";
            $params = array($id);
            $prep->prepare($sql, $params);
            if ($prep->getNumberOfRecords() == 1) {
                $prep->fetch();
                $data = $prep->getResults();
                $props = $classe->getProperties();
                foreach($props as $prop) {
                    $n = $prop->getName();
                    $prop->setValue($this, $data[$n]);
                }
            }
            else {
                $props = $classe->getProperties();
                foreach($props as $prop) {
                    $n = $prop->getName();
                    $prop->setValue($this, "");
                }
            }
        }
        $this->__required = array();
    }
	
	/**
	 * Effettua una insert o un update di un record. Tramite introspezione recupera la tabella su cui fare la query e i dati da inserire/salvare
	 */
    public function save() {
        $classe = new ReflectionClass(get_class($this)); //introspezione sulla classe
        $tab = $classe->getConstant("TABELLA");
        $props = $classe->getProperties(); //recupero la variabili d'istanza della classe
        $dbconn = DB::get();
        $prep = $dbconn->getPreparedStatement();
        if ($this->id == "") {
            $sql = "insert into {$tab}(";
            $i = 0;
            foreach ($props as $prop) {
                if ($prop->getName() != "id" && substr($prop->getName(), 0, 2) != "__") {
                    if ($i != 0)
                        $sql .= ", ";
                    $sql .= $prop->getName();
                    $i++;
                }
            }
            $sql .= ")";
            $sql .= " values(";
            $params = array();
            $qm = array();
            foreach ($props as $prop) {
                if ($prop->getName() != "id" && substr($prop->getName(), 0, 2) != "__") {
                    $qm[] = "?";
                    $params[] = $prop->getValue($this);
                }
            }
            $sql .= implode(", ", $qm);
            $sql .= ")";
            $prep->prepare($sql, $params);
            $newId = $prep->getId();
            $this->id = $newId;
            $logger = LoggerFactory::getLogger();
            $logger->log($sql);

        }
        else {
            $sql = "update {$tab} set "; //costruisco la query
            $sets = array();
            $params = array();
            foreach ($props as $prop) {
                if ($prop->getName() != "id" && substr($prop->getName(), 0, 2) != "__") {
                    $params[] = $prop->getValue($this);
                    $sets[] = $prop->getName()." = ?";
                }
            }
            $sql .= implode(", ", $sets);
            $sql .= " where id = ?";
            $params[] = $this->id;
            $prep->prepare($sql, $params);
        }
    }

    /**
     * elimina un record dalla tabella
     *
     */
    public function delete() {
        $classe = new ReflectionClass(get_class($this)); //introspezione sulla classe
        $tab = $classe->getConstant("TABELLA");
        $dbconn = DB::get();
        $prep = $dbconn->getPreparedStatement();
        $sql = "delete from {$tab} where id = ?";
        $params = array($this->id);
        $prep->prepare($sql, $params);
    }

	
	/**
	 * Genera un form per l'editing di un record di una tabella. 
	 * Tramite introspezione recupero la tabella e analizzandola genero i widget opportuni
	 * @return $form: un oggetto Form che rappresenta il form per l'editing del record
	 */
	public function getForm() {
            $form = new Form();
            $class = get_class($this);
            $classe = new ReflectionClass($class); //introspezione sulla classe
            $tab = $classe->getConstant("TABELLA");
            $dbconn = DB::get();
            $c = $dbconn->getCursor();
            $sql = "describe {$tab}";
            $c->execute($sql);
            $f = "";
            $val = "";
            while ($data = $c->fetch()) {
                if ($data['Field'] == "id") {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new HiddenField($data['Field'], $val, "", "");
                }
                elseif (strpos($data['Type'], "int") !== false) {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new TextField($data['Field'], $val, "", "");
                }
                elseif (strpos($data['Type'], "varchar") !== false) {
                    $p = $classe->getProperty($data['Field']);
                    $maxlength = substr($data['Type'], 8, -1);
                    $val = $p->getValue($this);
                    $f = new TextField($data['Field'], $val, "", "", false, false, "", $maxlength);
                }
                elseif (strpos($data['Type'], "text") !== false) {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new TextareaField($data['Field'], $val, "", "");
                }
                elseif (strpos($data['Type'], "enum") !== false) {
                    $ch = substr($data['Type'], 5, -1);
                    $ch = explode(",", $ch);
                    $choices = array();
                    for ($i = 0; $i < count($ch); $i++) {
                        $ch[$i] = str_replace("'", "", $ch[$i]);
                        $choices[$i]['val'] = $ch[$i];
                        $choices[$i]['label'] = $ch[$i];
                    }
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new SelectField($data['Field'], $val, $choices);
                }
                elseif ($data['Type'] == "date") {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new DateField($data['Field'], $val);
                }
                elseif ($data['Type'] == "time") {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new TimeField($data['Field'], $val);
                }
                elseif ($data['Type'] == "datetime") {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new DatetimeField($data['Field'], $val);
                }
                else {
                    $p = $classe->getProperty($data['Field']);
                    $val = $p->getValue($this);
                    $f = new TextField($data['Field'], $val, "", "");
                }
                if ($this->__required[$data['Field']])
                    $f->setRequired();
                if ($f != "")
                    $form->addField($f);
            }
            return $form;
	}
	
	/**
	 * Sovrascrivo il metodo __call per implementare automaticamente i setter e i getter
	 * Le chiamate devono essere nel formato $obj->getProperty() e $obj->setProperty($value)
	 */
	/*
	public function __call($m, $args) {
		$match = array();
		$classe = new ReflectionClass(get_class($this)); 
		if (ereg("^set([A-Z].*)$", $m, $match)) {
			try { 
				$prop = $classe->getProperty(strtolower($match[1]));
				$prop->setValue($this, $args[0]);
			}
			catch (ReflectionException $e) {
				return;
			}
		}
		elseif (ereg("^get([A-Z].*)$", $m, $match)) {
			try {
				$prop = $classe->getProperty(strtolower($match[1]));
				return $prop->getValue($this);
			}
			catch (ReflectionException $e) {
				return "";
			}
		}
	}
	*/
	
	/**
	 * Crea una copia di un oggetto. Setta $this->id a vuoto per evitare id duplicati
	 * Utilizzo: $obj2 = clone $obj;
	 */

    public function __clone() {
        $this->id = "";
    }
	
	/**
	 * Carica le variabili d'istanza di un oggetto a partire dai campi di un form, se il form e' valido
	 * @param $f: un oggetto Form, i cui campi devono chiamarsi come le variabili d'istanza dell'oggetto
	 * @param: true se il form e' valido, false altrimenti
	 */
    public function loadFromForm(Form $f) {
        if ($f->isValid()) {
            $classe = new ReflectionClass(get_class($this));
            $props = $classe->getProperties();
            foreach($props as $p) {
                if ($f->getFieldValue($p->getName()) != "") {
                    $p->setValue($this, $f->getFieldValue($p->getName()));
                }
            }
            return true;
        }
        else
            return false;
    }
	/**
	 * ESEMPIO SALVATAGGIO OGGETTO DA FORM
	 * $obj = new Obj();
	 * $f = $obj->getForm();
	 * $f->loadValues($_POST);
	 * $obj->loadFromForm($f);
	 * $obj->save();
	 * 
	 */
	
	/**
	 * Setta una condizione da applicare quando si chiama get()
	 * @param $w: la condizione sql
	 */
    public function setWhere($w) {
        $this->__where = $w;
    }
	
	/**
	 * Setta un ordinamento da applicare quando si chiama get()
	 * @param $o: la clausola di ordinamento sql
	 */
    public function setOrder($o) {
        $this->__order = $o;
    }
	
	/**
	 * Conta i record, applicando la condizione se $this->__where e' settato
	 * @return: il numero di record
	 */
    public function countAll() {
        $classe = new ReflectionClass(get_class($this)); //introspezione sulla classe
        $tab = $classe->getConstant("TABELLA");
        $dbconn = DB::get();
        $c = $dbconn->getCursor();
        $sql = "select count(*) as tot from {$tab}";
        if ($this->__where != "")
                $sql .= " where {$this->__where}";
        $c->execute($sql);
        return $c->fetch('tot');
    }
	
	/**
	 * Restituisce un array di oggetti, applicando la condizione se $this->__where e' settato
	 * e l'ordinamento se $this->__order e' settato
	 * @param $start: il record da cui partire
	 * @param $perpag: il numero di record da restituire
	 * @return: un array di oggetti
	 */
    public function get($start="", $perpag="") {
        $classe = new ReflectionClass(get_class($this)); //introspezione sulla classe
        $tab = $classe->getConstant("TABELLA");
        $out = array();
        $i = 0;
        $dbconn = DB::get();
        $c = $dbconn->getCursor();
        $sql = "select * from {$tab}";
        if ($this->__where != "")
            $sql .= " where {$this->__where}";
        if ($this->__order != "")
            $sql .= " order by {$this->__order}";
        if ($start !== "")
            $sql .= " limit {$start}";
        if ($perpag !== "")
            $sql .= ", {$perpag}";
        $c->execute($sql);
        while ($data = $c->fetch()) {
            $obj = $classe->newInstance();
            $props = $classe->getProperties();
            foreach ($props as $p) {
                $n = $p->getName();
                $p->setValue($obj, stripslashes($data[$n]));
            }
            $out[$i] = $obj;
            $i++;
        }
        return $out;
    }
	
	/**
	 * Esegue una query custom e ritorna il cursore
	 * @param $sql: la query
	 * @return: il cursore che punta ai record selezionati
	 */
    public function query($sql) {
        $dbconn = DB::get();
        $c = $dbconn->getCursor();
        $c->execute($sql);
        return $c;
    }
	
	/**
	 * Restituisce un array di coppie id-valore da usare per costruire un SelectField
	 *
	 * @param unknown_type $campo: il campo da usare come etichetta nella select
	 * @return:l'array di coppie id-valore 
	 */
    public function getChoices($campo) {
        $classe = new ReflectionClass(get_class($this)); //introspezione sulla classe
        $tab = $classe->getConstant("TABELLA");
        $dbconn = DB::get();
        $prep = $dbconn->getPreparedStatement();
        $out = array();
        $i = 0;
        $sql = "select id, {$campo} as __campo from {$tab} order by {$campo}";
        $prep->prepare($sql, array());
        while ($prep->fetch()) {
            $data = $prep->getResults();
            $out[$i]['val'] = $data['id'];
            $out[$i]['label'] = $data['__campo'];
            $i++;
        }
        return $out;
        //return $c; //restituisco il cursore per risparmiare memoria
    }
    
    public function getSelect($campo, $nome, $valore, $classe="", $label="") {
    	$choices = $this->getChoices($campo);
    	$s = new SelectField($nome, $valore, $choices, $classe, $label);
    	return $s;
    }
	
	/**
	 * Rende obbligatorio un campo
	 *
	 * @param unknown_type $nome: il nome del campo
	 */
    public function setRequired($nome) {
        $this->__required[$nome] = true;
    }
    
    public function asTable($class="") {
    	$out = "";
    	$out .= "< class=\"{$class}\">";
    	$classe = new ReflectionClass(get_class($this));
        $props = $classe->getProperties();
        foreach($props as $p) {
        if (substr($p->getName(), 0, 2) != "__") {
        	$out .= "<tr>";
        	if ($p->getName() == "id") {
        		$out .= "<td><a href=\"{$this->getUrl()}\">{$p->getName()}</a></td>";
        	}
        	else {
        		$out .= "<td>{$p->getName()}</td>";
        	}
        	$out .= "<td>{$p->getValue($this)}</td>";
        	$out .= "</tr>";
            }
        }
    	$out .= "</table>";
    	return $out;
    }
    
    public function getUrl() {
    	return "";
    }
}
?>