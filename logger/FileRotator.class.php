<?php
class FileRotator {

   public static function rotateFiles($file) {
        $parametri = ParametriManager::get();
        $pathLog = $parametri->getValue("log_dir");
        $fileLog = basename($file);
        $files = glob($pathLog . $fileLog . ".*");
        $oldNum = $parametri->getValue("old_file_num");
        $maxIndex = 0;
        if (count($files) > 0) {
            $maxIndex = self::getMaxIndex($files);
            if ($maxIndex == $oldNum) {
                unlink($pathLog . $fileLog . ".".$maxIndex);
                $maxIndex--;
            }
            for ($i = $maxIndex; $i >= 0; $i--) {
                $from = $pathLog . $fileLog . ".".$i;
                $to = $pathLog . $fileLog . ".".($i + 1);
                rename($from, $to);
            }
        }
        $from = $pathLog . $fileLog;
        $to = $pathLog . $fileLog . ".0";
        rename($from, $to);

        touch($pathLog . $fileLog);
    }

    public static function getMaxIndex($files) {
        $max = 0;
        foreach($files as $f) {
            $tokens = explode(".", $f);
            if ($tokens[count($tokens) - 1] > $max) {
                $max = $tokens[count($tokens) - 1];
            }
        }
        return $max;
    }
}
?>
