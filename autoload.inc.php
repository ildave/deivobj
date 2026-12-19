<?php
function __autoload($classe) {
	if ($classe == "DB" ||
		$classe == "MySQLCursor" ||
		$classe == "MySQLPreparedStatement" ||
		$classe == "Record") {
		require_once("classi/orm/".$classe.".class.php");
	}
	elseif ($classe == "BaseField" ||
			$classe == "CheckboxField" ||
			$classe == "DateField" ||
			$classe == "DatetimeField" ||
			$classe == "FileField" ||
			$classe == "Form" ||
			$classe == "HiddenField" ||
			$classe == "PasswordField" ||
			$classe == "RadioField" ||
			$classe == "SelectField" ||
			$classe == "TextareaField" ||
			$classe == "TextField" ||
			$classe == "TimeField") {
		require_once("classi/form/".$classe.".class.php");
	}
	elseif ($classe == "AbstractLogger" ||
			$classe == "Logger" ||
			$classe == "LoggerFactory" ||
			$classe == "NullLogger" ||
			$classe == "FileRotator") {
		require_once("classi/logger/".$classe.".class.php");
	}
	elseif ($classe == "Paginator" ||
			$classe == "ParametriManager" ||
			$classe == "Session" ||
			$classe == "Thumbnail" ||
			$classe == "Utils") {
		require_once("classi/utils/".$classe.".class.php");
	}
	else {
		require_once("classi/".$classe.".class.php");
	}
}
?>