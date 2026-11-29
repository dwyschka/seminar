<?php

declare(strict_types=1);

namespace FvSeminar\Services\Document;

use Doctrine\DBAL\Connection;
use DateTime;
use FvSeminar\Models\Document\Document;
use FvSeminar\Setup\ConstantsProvider;
use Monolog\Logger;
use Shopware\Components\Model\ModelManager;
use Shopware_Components_TemplateMail;
use Zend_Mime;

class DocumentMailService
{
    /** Maximale fehlgeschlagene Versandversuche pro Dokument */
    private int $maxAttempts = 5;

    private ModelManager $modelManager;
    private Connection $connection;
    private Shopware_Components_TemplateMail $templateMail;
    private Logger $pluginLogger;

    public function __construct(
        ModelManager $modelManager,
        Connection $connection,
        Shopware_Components_TemplateMail $templateMail,
        Logger $pluginLogger
    ) {
        $this->modelManager = $modelManager;
        $this->connection = $connection;
        $this->templateMail = $templateMail;
        $this->pluginLogger = $pluginLogger;
    }

    /**
     * Verschickt fuer alle noch nicht benachrichtigten Dokumente eine E-Mail mit dem
     * PDF als Anhang. Dokumente ohne aufloesbare Kundennummer/E-Mail (Kunde noch
     * nicht registriert) bleiben offen und werden erneut versucht.
     */
    public function processMails(): string
    {
        $errorMsg = '';
        $documents = $this->modelManager->getRepository(Document::class)->findBy([
            'mailSent' => false,
        ], ['indexedAt' => 'ASC']);

        foreach ($documents as $document) {
            /** @var Document $document */
            if ($document->getMailAttempts() >= $this->maxAttempts) {
                if ($document->getMailStatus() !== Document::MAIL_STATUS_BLOCKED) {
                    $document->setMailStatus(Document::MAIL_STATUS_BLOCKED);
                    $this->pluginLogger->warning('DocumentsMail', [
                        'message' => 'E-mail dispatch blocked after ' . $this->maxAttempts . ' attempts',
                        'fileName' => $document->getFileName(),
                        'mailError' => $document->getMailError(),
                    ]);
                }
                continue;
            }

            $error = $this->sendDocumentMail($document);
            if ($error === null) {
                $document->setMailSent(true);
                $document->setMailSentAt(new DateTime());
                $document->setMailStatus(Document::MAIL_STATUS_SENT);
                $document->setMailError(null);
            } else {
                $errorMessage = $errorMsg . $document->getFileName() . ': ' . $error . "\n";
                $errorMsg = $errorMessage;

                $document->setMailAttempts($document->getMailAttempts() + 1);
                $document->setMailStatus(Document::MAIL_STATUS_FAILED);
                $document->setMailError($error);
                if ($document->getMailAttempts() >= $this->maxAttempts) {
                    $document->setMailStatus(Document::MAIL_STATUS_BLOCKED);
                }

                $this->pluginLogger->error('DocumentsMail', [
                    'message' => $error,
                    'fileName' => $document->getFileName(),
                    'customerNumber' => $document->getCustomerNumber(),
                ]);
            }
        }

        try {
            $this->modelManager->flush();
        } catch (\Throwable $e) {
            $errorMsg .= 'Documents mail: flush failed: ' . $e->getMessage();
            $this->pluginLogger->error('DocumentsMail', ['message' => $e->getMessage()]);
        }

        return $errorMsg;
    }

    private function sendDocumentMail(Document $document): ?string
    {
        try {
            $customer = $this->resolveCustomer($document->getCustomerNumber());
            if ($customer === null || empty($customer['email'])) {
                return 'Customer ' . $document->getCustomerNumber() . ' not found or has no e-mail address.';
            }

            if (!is_file($document->getFilePath()) || !is_readable($document->getFilePath())) {
                return 'Document file not found or not readable: ' . $document->getFilePath();
            }

            $context = [
                'customerNumber' => $document->getCustomerNumber(),
                'customerSalutation' => $customer['salutation'] ?? null,
                'customerFirstname' => $customer['firstname'] ?? null,
                'customerLastname' => $customer['lastname'] ?? null,
                'documentType' => $document->getDocumentType(),
                'seminarNr' => $document->getSeminarNr(),
                'fileName' => $document->getFileName(),
            ];

            $mail = $this->templateMail->createMail(
                ConstantsProvider::DOCUMENT_MAIL_TEMPLATE,
                $context
            );

            $mail->createAttachment(
                file_get_contents($document->getFilePath()),
                'application/pdf',
                Zend_Mime::ENCODING_BASE64,
                Zend_Mime::DISPOSITION_ATTACHMENT,
                $document->getFileName()
            );

            $mail->addTo($customer['email']);
            $mail->send();

            $this->pluginLogger->info('DocumentsMail', [
                'message' => 'Document mail sent to ' . $customer['email'],
                'fileName' => $document->getFileName(),
            ]);
        } catch (\Throwable $e) {
            return $e->getMessage();
        }

        return null;
    }

    /**
     * Loest die Kundennummer aus dem Dateinamen in eine Kunden-E-Mail auf
     * (s_user.customernumber, Name/E-Mail aus Rechnungsadresse).
     */
    private function resolveCustomer(string $customerNumber): ?array
    {
        try {
            $user = $this->connection->fetchAssociative(
                'SELECT u.email, b.salutation, b.firstname, b.lastname
                FROM s_user u
                LEFT JOIN s_user_billingaddress b ON b.userID = u.id
                WHERE u.customernumber = :customerNumber
                LIMIT 1',
                ['customerNumber' => $customerNumber]
            );
        } catch (\Throwable $e) {
            $this->pluginLogger->error('DocumentsMail', ['message' => $e->getMessage()]);

            return null;
        }

        return $user !== false ? $user : null;
    }
}
