<?php
class Form {
	protected $fields; //array associativo di oggetti di tipo BaseField, la chiave dell'array e' il nome del campo
	protected $classe;
	protected $errorMessages;

	public function __construct() {
		$this->fields = array();
		$this->errorMessages = array();
	}

	/**
	 * Aggiunge un campo al form
	 *
	 * @param BaseField $field: il campo da aggiungere
	 */
	public function addField(BaseField $field) {
		$this->fields[$field->getName()] = $field;
	}

	/**
	 * Restituisce la rappresentazione come stringa html del form
	 *
	 * @return $out: la stringa html
	 */
	public function render() {
		if ($this->isValid()) {
			$out = "";
			foreach($this->fields as $f) {
				$out .= "<div>";
				$out .= $f->render();
				$out .= "</div>";
			}
			return $out;
		}
		else
			return implode("<br>", $this->getErrorMessages());
	}

	/**
	 * Restituisce la rappresentazione come tabella html del form, se il form e' valido
	 *
	 * @return $out: la stringa html se il form e' valido, l'array di errori altrimenti
	 */
	public function toTable() {
		if ($this->isValid()) {
			$out = "<table class=\"{$this->classe}\">";
			foreach($this->fields as $f) {
				$out .= "<tr>";
				$out .= $f->toTable();
				$out .= "</tr>";
			}
			$out .= "</table>";
			return $out;
		}
		else
			return implode("<br>", $this->getErrorMessages());
	}

	/**
	 * Carica i valori dei campi del form
	 *
	 * @param array $val: un array associativo: le chiavi devono essere uguali
	 * ai nomi dei campi di cui si vuole settare il valore
	 */
	public function loadValues(array $val) {
		foreach($val as $k => $v) {
			if (array_key_exists($k, $this->fields)) {
				if (!is_array($v)) {
					$this->fields[$k]->setValore($v);
				}
				else {
					$arr = $v;
					if (count($arr) == 6) { //DatetimeField
						$dataora = "{$arr[5]}-{$arr[4]}-{$arr[3]} {$arr[0]}:{$arr[1]}:{$arr[2]}";
						$this->fields[$k]->setValore($dataora);
					}
					elseif ($arr[2] > 60) { //DateField
						$data = "{$arr[2]}-{$arr[1]}-{$arr[0]}";
						$this->fields[$k]->setValore($data);
					}
					else { // TimeField
						$ora = "{$arr[0]}-{$arr[1]}-{$arr[2]}";
						$this->fields[$k]->setValore($ora);
					}
				}		
			}
		}
	}

	/**
	 * Restituisce il valore del campo che si chiama $nome
	 *
	 * @param $nome: il nome del campo di cui si vuole il valore
	 * @return: il valore del campo se esiste, la stringa vuota altrimenti
	 */
	public function getFieldValue($nome) {
		if (isset($this->fields[$nome]))
		    return $this->fields[$nome]->getValore();
		else
		    return "";
	}

	public function __toString() {
		return $this->toTable();
	}

//        public function __toString() {
//            return $this->render();
//        }

	/**
	 * Setta un campo del form
	 *
	 * @param unknown_type $i: l'indice del campo da settare
	 * @param BaseField $field: il campo
	 */
	public function setField(BaseField $field) {
		$this->fields[$field->getName()] = $field;
	}
	
	/**
	 * Elimina un campo dal form
	 *
	 * @param unknown_type $nome: il nome del campo da eliminare
	 */
	public function removeField($nome) {
		unset($this->fields[$nome]);
	}
	
	/**
	 * Controlla se tutti i campi richiesti di un form sono valorizzati
	 * @return: true se tutti i campi richiesti sono valorizzati, false altrimenti
	 */
	public function isValid() {
		$flag = true;
		foreach($this->fields as $field) {
			if (($field->isRequired()) && ($field->getValore() == "")) {
				$flag =  false;
				array_push($this->errorMessages, "Il campo {$field->getLabel()} deve essere valorizzato");
			}
		}
		return $flag;
	}
	
	/**
	 * Restituisce gli errori del form
	 *
	 * @return $this->errorMessages: l'array che contiene gli errori
	 */
	public function getErrorMessages() {
		return $this->errorMessages;
	}
	
	/**
	 * Setta la label di un campo
	 *
	 * @param unknown_type $field: il nome del campo
	 * @param unknown_type $label: la label
	 */
	public function setFieldLabel($field, $label) {
		$this->fields[$field]->setLabel($label);
	}

        public function setFieldPostLabel($field, $postLabel) {
            $this->fields[$field]->setPostLabel($postLabel);
        }
	
	public function setFieldSize($field, $size) {
		$this->fields[$field]->setSize($size);
	}
	
    public function setFieldClass($field, $classe) {
        $this->fields[$field]->setClasse($classe);
    }
    
    public function setFieldId($field, $id) {
    	$this->fields[$field]->setId($id);
    }

    public function setFieldValue($field, $value) {
        $this->fields[$field]->setValore($value);
    }

    public function setReadonly($field) {
        $this->fields[$field]->setReadonly();
    }
    
    public function setClasse($c) {
    	$this->classe = $c;
    }
}
?>