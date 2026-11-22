<?php

declare(strict_types=1);

namespace FvSeminar\Components\Utils;

class Cli
{
    /**
     * @throws \Exception
     */
    public static function getPhpBinaryPath(mixed $cliPath): ?string
    {
        if (!$cliPath || false === self::checkPhpBinaryPath($cliPath)) {
            $cliPath = PHP_BINDIR . '/php';
            if (false === self::checkPhpBinaryPath($cliPath)) {
                throw new \Exception('No php-binaries found! Please provide valid binary path.');
            }
        }

        return $cliPath;
    }

    protected static function checkPhpBinaryPath(mixed $cliPath): bool
    {
        exec($cliPath . ' -v', $output, $returnVar);

        if (!str_contains(strval($output[0]), 'PHP')) {
            return false;
        }

        return true;
    }
}
