<?php
require_once("autoload.inc.php");
$dbconn = DB::get();
$c = $dbconn->getCursor();
$c2 = $dbconn->getCursor();
$sql = "show tables";
$c->execute($sql);
while ($data = $c->fetch()) {
	foreach ($data as $tab) {
		$nomeclasse = ucfirst($tab);
		$fp = fopen("/temp/classi_generate/{$nomeclasse}.class.php", "w");
		print "TABELLA: {$tab} NOMECLASSE: {$nomeclasse}<br />\n";
		fwrite($fp, "<?php\n");
		fwrite($fp, "class {$nomeclasse} extends Record {\n");
		fwrite($fp, "\tconst TABELLA = \"{$tab}\";\n");
		$sql2 = "describe {$tab}";
		$c2->execute($sql2);
		while ($data2 = $c2->fetch()) {
			fwrite($fp, "\tpublic \${$data2['Field']};\n");
		}
		fwrite($fp, "}\n");
		fwrite($fp, "?>");
		fclose($fp);
	}
}
?>
