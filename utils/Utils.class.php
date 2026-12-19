<?php
class Utils {
	public static function debugArray($a) {
		print "<pre>";
		print_r($a);
		print "</pre>";
	}

	public static function dumpVar($v) {
		print "<pre>";
		var_dump($v);
		print "</pre>";
	}

	public static function DBDate() {
		return date("Y-m-d");
	}

	public static function DBDateTime() {
		return date("Y-m-d H:i:s");
	}

	public static function slugify($text) {
		$text = trim($text);
		$text = str_replace(".", "", $text);
		$text = self::removeAccents($text);
		// replace non letter or digits by -
		$text = preg_replace('~[^\\pL\d]+~u', '-', $text);
		// trim
		$text = trim($text, '-');
		// lowercase
		$text = strtolower($text);
		// remove unwanted characters
		$text = preg_replace('~[^-\w]+~', '', $text);
		if (empty($text)) {
			return 'n-a';
		}
		return $text;
	}

	public static function removeAccents($text) {
		$a = array('À','Á','Â','Ã','Ä','Å','Æ','Ç','È','É','Ê','Ë','Ì','Í','Î','Ï','Ð','Ñ','Ò','Ó','Ô','Õ','Ö','Ø','Ù','Ú','Û','Ü','Ý','ß','à','á','â','ã','ä','å','æ','ç','è','é','ê','ë','ì','í','î','ï','ñ','ò','ó','ô','õ','ö','ø','ù','ú','û','ü','ý','ÿ','Ā','ā','Ă','ă','Ą','ą','Ć','ć','Ĉ','ĉ','Ċ','ċ','Č','č','Ď','ď','Đ','đ','Ē','ē','Ĕ','ĕ','Ė','ė','Ę','ę','Ě','ě','Ĝ','ĝ','Ğ','ğ','Ġ','ġ','Ģ','ģ','Ĥ','ĥ','Ħ','ħ','Ĩ','ĩ','Ī','ī','Ĭ','ĭ','Į','į','İ','ı','Ĳ','ĳ','Ĵ','ĵ','Ķ','ķ','Ĺ','ĺ','Ļ','ļ','Ľ','ľ','Ŀ','ŀ','Ł','ł','Ń','ń','Ņ','ņ','Ň','ň','ŉ','Ō','ō','Ŏ','ŏ','Ő','ő','Œ','œ','Ŕ','ŕ','Ŗ','ŗ','Ř','ř','Ś','ś','Ŝ','ŝ','Ş','ş','Š','š','Ţ','ţ','Ť','ť','Ŧ','ŧ','Ũ','ũ','Ū','ū','Ŭ','ŭ','Ů','ů','Ű','ű','Ų','ų','Ŵ','ŵ','Ŷ','ŷ','Ÿ','Ź','ź','Ż','ż','Ž','ž','ſ','ƒ','Ơ','ơ','Ư','ư','Ǎ','ǎ','Ǐ','ǐ','Ǒ','ǒ','Ǔ','ǔ','Ǖ','ǖ','Ǘ','ǘ','Ǚ','ǚ','Ǜ','ǜ','Ǻ','ǻ','Ǽ','ǽ','Ǿ','ǿ');
		$b = array('A','A','A','A','A','A','AE','C','E','E','E','E','I','I','I','I','D','N','O','O','O','O','O','O','U','U','U','U','Y','s','a','a','a','a','a','a','ae','c','e','e','e','e','i','i','i','i','n','o','o','o','o','o','o','u','u','u','u','y','y','A','a','A','a','A','a','C','c','C','c','C','c','C','c','D','d','D','d','E','e','E','e','E','e','E','e','E','e','G','g','G','g','G','g','G','g','H','h','H','h','I','i','I','i','I','i','I','i','I','i','IJ','ij','J','j','K','k','L','l','L','l','L','l','L','l','l','l','N','n','N','n','N','n','n','O','o','O','o','O','o','OE','oe','R','r','R','r','R','r','S','s','S','s','S','s','S','s','T','t','T','t','T','t','U','u','U','u','U','u','U','u','U','u','U','u','W','w','Y','y','Y','Z','z','Z','z','Z','z','s','f','O','o','U','u','A','a','I','i','O','o','U','u','U','u','U','u','U','u','U','u','A','a','AE','ae','O','o');
		$text =  str_replace($a, $b, $text);
//		$text = htmlentities(utf8_decode($text));
//		$remove = array("&amp;", "acute", "grave", "circ", "tilde", "uml");
//		$text = str_replace($remove, "", $text);	
		return $text;
	}
	
	public static function writeTagsFile() {
		$parametri = ParametriManager::get();
		$fp = fopen($parametri->getValue("tag_file"), "w");
		$data = date("Ymd.His");
		$dbconn = DB::get();
		
		$prep = $dbconn->getPreparedStatement();
		$sql = "select id_persona, group_concat(id_tag separator '; ') as tags
				from tag_persone
				where tipo = ?
				group by id_persona";
		$prep->prepare($sql, array('g'));
		while ($prep->fetch()) {
			$result = $prep->getResults();
			$id = $result['id_persona'];
			$tags = $result['tags'];
			fwrite($fp, "g_{$id}| | |{$data}|[{$tags}]\n");
		}
		
		$prep = $dbconn->getPreparedStatement();
		$sql = "select id_persona, group_concat(id_tag separator '; ') as tags
				from tag_persone
				where tipo = ?
				group by id_persona";
		$prep->prepare($sql, array('f'));
		while ($prep->fetch()) {
			$result = $prep->getResults();
			$id = $result['id_persona'];
			$tags = $result['tags'];
			fwrite($fp, "f_{$id}| | |{$data}|[{$tags}]\n");
		}
		
		fclose($fp);
	}
	
	public static function uploadTagsFile() {
		$parametri = ParametriManager::get();
		$url = $parametri->getValue("tag_upload_url");
		
		$postData = array();
		$postData[ 'theFile' ] = "@".$parametri->getValue("tag_file");
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, $url );
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_POST, 1 );
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postData );
		
		$response = curl_exec( $ch );
	}
	
	public static function updateTagsInfos() {
		self::writeTagsFile();
		self::uploadTagsFile();
	}
	
}
?>