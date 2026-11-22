<?php

declare(strict_types=1);

namespace FvSeminar\Components\Utils;

use SplFileInfo;

class FileHelper
{
    public function dirToArray(string $dir): array
    {
        $result = array();
        $cDir = scandir($dir);

        foreach ($cDir as $key => $value) {
            if (!in_array($value, array(".",".."))) {
                if (is_dir($dir . DIRECTORY_SEPARATOR . $value)) {
                    $result[$value] = $this->dirToArray($dir . DIRECTORY_SEPARATOR . $value);
                } else {
                    $result[] = $value;
                }
            }
        }
        return $result;
    }

    public function getHumanFilesize(float $bytes, int $precision = 2): string
    {
        $unit = ["B", "KB", "MB", "GB"];
        $exp = floor(log($bytes, 1024)) | 0;

        return number_format(round($bytes / (pow(1024, $exp)), $precision), 2, ',', '.') . ' ' . $unit[$exp];
    }

    private function isUTF8(mixed $string): bool
    {
        for ($idx = 0, $strlen = strlen($string); $idx < $strlen; $idx++) {
            $byte = ord($string[$idx]);

            if ($byte & 0x80) {
                if (($byte & 0xE0) == 0xC0) {
                    $bytes_remaining = 1;
                } elseif (($byte & 0xF0) == 0xE0) {
                    $bytes_remaining = 2;
                } elseif (($byte & 0xF8) == 0xF0) {
                    $bytes_remaining = 3;
                } else {
                    return false;
                }

                if ($idx + $bytes_remaining >= $strlen) {
                    return false;
                }

                while ($bytes_remaining--) {
                    if ((ord($string[++$idx]) & 0xC0) != 0x80) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    public function isFileEncodingUTF8(SplFileInfo $importFile): bool
    {
        $handle = fopen($importFile->getRealPath(), "r");
        $check_string = "";
        $line = 1;
        if ($handle) {
            while ((($buffer = fgets($handle, 4096)) !== false) && $line < 11) {
                $check_string .= $buffer;
                $line++;
            }
            fclose($handle);

            return $this->isUTF8($check_string);
        }

        return false;
    }
}
