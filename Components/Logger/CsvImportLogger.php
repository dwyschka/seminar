<?php

declare(strict_types=1);

namespace FvSeminar\Components\Logger;

use FilesystemIterator;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\HandlerInterface;
use Symfony\Component\Filesystem\Filesystem;
use DateTime;
use Exception;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CsvImportLogger extends Logger
{
    private float|string $timer;
    private Filesystem $filesystem;
    private string $logDir;
    private string $logSubFolder;
    private string $filename;
    private ?int $lifetimeInDays = 30;

    public function __construct(
        Filesystem $filesystem,
        ?int $lifetimeInDays,
        string $logDir
    ) {
        parent::__construct('CSV-Import');
        $this->filesystem = $filesystem;
        $this->lifetimeInDays = $lifetimeInDays;
        $this->logDir = $logDir;
        $this->setFilename(
            date('Y-m-d_H-i-s') . '_' . rand(100, 999) . '.log'
        );
    }

    /**
     * @throws Exception
     */
    public function pushHandler(HandlerInterface $handler): Logger
    {
        $logFolder = $this->getLogFolder();

        if (!is_dir($logFolder)) {
            throw new \Exception('Folder ' . $logFolder . ' not available.');
        }

        $streamHandler = new StreamHandler(
            $logFolder . '/' . $this->getFilename(),
            static::DEBUG,
            true,
            0777
        );

        try {
            $this->deleteOldLogfiles($logFolder);
        } catch (Exception $e) {
            $this->addError('Error deleting logfiles', [
                'message' => $e->getMessage()
            ]);
        }

        return parent::pushHandler($streamHandler);
    }

    /**
     * @throws Exception
     */
    protected function deleteOldLogfiles(string $path): void
    {
        $dir = new RecursiveDirectoryIterator(realpath($path), FilesystemIterator::SKIP_DOTS);
        $iterator = new RecursiveIteratorIterator($dir);

        if (is_null($this->lifetimeInDays) or $this->lifetimeInDays <= 0) {
            throw new \Exception('Wrong value for config var "log-lifetime".');
        }
        $lifetimeInSeconds = $this->lifetimeInDays * 86400;

        /** @var \SplFileInfo $file */
        foreach ($iterator as $file) {
            if (in_array($file->getExtension(), ['log','csv']) and (time() - $file->getCTime()) >= $lifetimeInSeconds) {
                $this->addDebug(
                    'Deleting logfile older than ' . $this->lifetimeInDays . ' days: ' . $file->getFilename()
                );
                $this->filesystem->remove($file->getRealPath());
            }
        }
    }

    public function addDebug(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::DEBUG, $message, $context);
    }

    public function addInfo(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::INFO, $message, $context);
    }

    public function addNotice(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::NOTICE, $message, $context);
    }

    public function addWarning(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::WARNING, $message, $context);
    }

    public function addError(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::ERROR, $message, $context);
    }

    public function addCritical(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::CRITICAL, $message, $context);
    }

    public function addAlert(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::ALERT, $message, $context);
    }

    public function addEmergency(string $message, array $context = []): bool
    {
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(static::EMERGENCY, $message, $context);
    }

    public function addException(
        string $message,
        Exception $exception,
        bool $logStacktrace = true,
        array $context = []
    ): bool {
        $context['exception'] = get_class($exception);
        $context['message'] = $exception->getMessage();

        if ((bool)$logStacktrace === true) {
            $context['stacktrace'] = $exception->getTraceAsString();
        }
        $context = $this->addAdditionalDataToContext($context);

        return $this->addRecord(
            static::CRITICAL,
            $message,
            $context
        );
    }

    protected function addAdditionalDataToContext(array $context): array
    {
        $context = $this->addClassLocationToContext($context);

        return $this->addMemoryUsageToContext($context);
    }

    protected function addClassLocationToContext(array $context): array
    {
        $stacktrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 4);
        $context['location'] = $stacktrace[3]['class'] . '::' . $stacktrace[3]['function'] . '()';

        return $context;
    }

    protected function addMemoryUsageToContext(array $context): array
    {
        $memoryUsageMb = round(memory_get_usage(true) / 1048576, 2);
        $context['memory'] = $memoryUsageMb . ' MiB';

        return $context;
    }

    public function logStart(): void
    {
        $this->timer = microtime(true);
        $startMsg = 'Start Import';
        $startLogParams = [
            'php_version'        => PHP_VERSION,
            'server_api'         => php_sapi_name(),
            'max_execution_time' => ini_get('max_execution_time'),
            'memory_limit'       => ini_get('memory_limit'),
            'max_input_time'     => ini_get('max_input_time')
        ];
        if (php_sapi_name() === 'cli') {
            $startLogParams['php_binaries'] = PHP_BINARY;
        }
        $this->addEmergency($startMsg, $startLogParams);
    }

    public function getStartTime(): DateTime
    {
        return DateTime::createFromFormat('U', $this->timer);
    }

    public function logEnd(): void
    {
        $this->addEmergency(
            'End Import',
            [
                'duration since \'Start.\'-log' => round(microtime(true) - $this->timer, 1) . ' seconds'
            ]
        );
    }

    public function getLogSubFolder(): string
    {
        return $this->logSubFolder;
    }

    public function setLogSubFolder(string $logSubFolder): void
    {
        $this->logSubFolder = $logSubFolder;
    }

    public function getLogDir(): string
    {
        return $this->logDir;
    }

    public function getLogFolder(): string
    {
        return $this->getLogDir() . '/' . $this->getLogSubFolder();
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): void
    {
        $this->filename = $filename;
    }
}
