<?php

declare(strict_types=1);

namespace FvSeminar\Bootstrap;

use Doctrine\DBAL\Connection;
use Doctrine\ORM\Tools\SchemaTool;
use FvSeminar\Models\Address\Address;
use FvSeminar\Models\Contact\Contact;
use FvSeminar\Models\Seminar\Catering;
use FvSeminar\Models\Seminar\CateringTranslation;
use FvSeminar\Models\Seminar\Seminar;
use FvSeminar\Models\Seminar\SeminarAddress;
use FvSeminar\Models\Seminar\SeminarAddressTranslation;
use FvSeminar\Models\Seminar\SeminarContact;
use FvSeminar\Models\Seminar\SeminarTranslation;
use FvSeminar\Models\Seminar\Stock;
use FvSeminar\Models\Document\Document;
use FvSeminar\Models\WaitingList\WaitingList;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\FvSeminar;
use Shopware\Components\Model\ModelManager;
use Shopware\Components\Plugin\Context\InstallContext;
use Shopware\Bundle\AttributeBundle\Service\CrudService;
use Shopware\Components\Plugin\Context\UninstallContext;
use RuntimeException;
use FvSeminar\Setup\AttributeDataProvider;
use Shopware\Components\Plugin\Context\UpdateContext;
use Enlight_Components_Db_Adapter_Pdo_Mysql;
use Shopware\Models\Mail\Mail;

class SetUp
{
    private ModelManager $models;
    private FvSeminar $bootstrap;
    private CrudService $crudService;
    private Connection $connection;
    protected string $logDir;
    private Enlight_Components_Db_Adapter_Pdo_Mysql $db;

    public function __construct(
        FvSeminar $bootstrap,
        CrudService $crudService,
        ModelManager $models,
        Enlight_Components_Db_Adapter_Pdo_Mysql $db,
        Connection $connection,
        $logDir
    ) {
        $this->models = $models;
        $this->crudService = $crudService;
        $this->bootstrap = $bootstrap;
        $this->db = $db;
        $this->connection = $connection;
        $this->logDir = $logDir;
    }

    public function install(InstallContext $context): array
    {
        if (!$this->createLogFolders()) {
            throw new RuntimeException('Cannot create required folders.');
        }
        $this->createSchema();
        $this->createAttributes();
        $this->createTemplateMailSeminarParticipation();
        $this->createTemplateMailCustomerDocument();

        return [
            'success'           => true,
            'invalidateCache'   => array('config')
        ];
    }

    public function uninstall(UninstallContext $context): void
    {
        if (!$context->keepUserData()) {
            $this->removeSchema();
            $this->removeAttributes();
        }
    }

    public function update(UpdateContext $updateContext): array
    {
        $this->createTemplateMailSeminarParticipation();
        $this->createTemplateMailCustomerDocument();

        if (!$this->databaseSchemaExists()) {

            $this->createAttributes();
        }

        if (version_compare($updateContext->getCurrentVersion(), '0.0.4', '<')) {
            $this->updateTo004();
        }

        if (version_compare($updateContext->getCurrentVersion(), '0.0.6', '<')) {
            $this->updateTo006();
        }

        if (version_compare($updateContext->getCurrentVersion(), '0.0.11', '<')) {
            $this->updateTo0011();
        }

        if (version_compare($updateContext->getCurrentVersion(), '0.0.12', '<')) {
            $this->updateTo0012();
        }

        if (version_compare($updateContext->getCurrentVersion(), '0.0.13', '<')) {
            $this->updateTo0013();
        }

        return array(
            'success'           => true,
            'invalidateCache'   => array('config')
        );
    }

    public function databaseSchemaExists(): bool
    {
        $columns = [];
        $attributes = AttributeDataProvider::getCustomAttributes();
        foreach ($attributes as $attribute) {
            $columns[] = $attribute['column'];
        }

        $_columns = $this->db->fetchCol('DESCRIBE s_articles_attributes');

        foreach ($columns as $column) {
            if (!in_array($column, $_columns)) {
                return false;
            }
        }

        return true;
    }

    private function createAttributes(): void
    {
        $attributes = AttributeDataProvider::getCustomAttributes();

        if (count($attributes) > 0) {
            try {
                foreach ($attributes as $attribute) {
                    $this->crudService->update(
                        $attribute['table'],
                        $attribute['column'],
                        $attribute['type'],
                        !empty($attribute['data']) ? $attribute['data'] : [],
                        null,
                        false,
                        $attribute['default']
                    );
                }

                $this->models->generateAttributeModels([
                    's_articles_attributes'
                ]);
            } catch (\Exception $e) {
            }
        }
    }

    private function removeAttributes(): void
    {
        $attributes = AttributeDataProvider::getCustomAttributes();

        foreach ($attributes as $attribute) {
            $this->crudService->delete(
                $attribute['table'],
                $attribute['column']
            );
        }
        $this->models->generateAttributeModels(
            [
                's_articles_attributes'
            ]
        );
    }

    private function createSchema(): bool
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(Address::class),
            $this->models->getClassMetadata(Contact::class),
            $this->models->getClassMetadata(Catering::class),
            $this->models->getClassMetadata(CateringTranslation::class),
            $this->models->getClassMetadata(Seminar::class),
            $this->models->getClassMetadata(SeminarAddress::class),
            $this->models->getClassMetadata(SeminarAddressTranslation::class),
            $this->models->getClassMetadata(SeminarContact::class),
            $this->models->getClassMetadata(SeminarTranslation::class),
            $this->models->getClassMetadata(Stock::class),
            $this->models->getClassMetadata(Document::class),
            $this->models->getClassMetadata(WaitingList::class),
        ];

        try {
            $tool->createSchema($classes);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function removeSchema(): void
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(Address::class),
            $this->models->getClassMetadata(Contact::class),
            $this->models->getClassMetadata(Catering::class),
            $this->models->getClassMetadata(CateringTranslation::class),
            $this->models->getClassMetadata(Seminar::class),
            $this->models->getClassMetadata(SeminarAddress::class),
            $this->models->getClassMetadata(SeminarAddressTranslation::class),
            $this->models->getClassMetadata(SeminarContact::class),
            $this->models->getClassMetadata(SeminarTranslation::class),
            $this->models->getClassMetadata(Stock::class),
            $this->models->getClassMetadata(Document::class),
            $this->models->getClassMetadata(WaitingList::class),
        ];

        try {
            $tool->dropSchema($classes);
        } catch (\Exception $e) {
        }
    }

    private function updateTo004(): bool
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(WaitingList::class),
        ];

        try {
            $tool->updateSchema($classes, true);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function updateTo006(): bool
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(Contact::class),
        ];

        try {
            $tool->updateSchema($classes, true);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function updateTo0011(): bool
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(WaitingList::class),
        ];

        try {
            $tool->updateSchema($classes, true);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function updateTo0012(): bool
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(WaitingList::class),
        ];

        try {
            $tool->updateSchema($classes, true);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function updateTo0013(): bool
    {
        $tool = new SchemaTool($this->models);
        $classes = [
            $this->models->getClassMetadata(Document::class),
        ];

        try {
            $tool->updateSchema($classes, true);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function createTemplateMailSeminarParticipation(): void
    {
        $mail = $this->models->getRepository('Shopware\Models\Mail\Mail')->findOneBy(array(
            'name' => ConstantsProvider::SEMINAR_PARTICIPATION_MAIL_TEMPLATE
        ));

        if (is_null($mail)) {
            $text = 'Sehr geehrte Damen und Herren,' . "\n\n";
            $text .= 'Sie sind Teilnehmer.' . "\n\n";

            $text .= 'Daten vom Seminar' . "\n";
            $text .= '{$fvSeminarTranslation.description}' . "\n";
            $text .= 'Termin: {$seminar.startDate|date_format:"%d.%m.%Y"}{if $seminar.durationDays > 0}, Dauer {$seminar.durationDays} Tag/e{/if}' . "\n";
            $text .= '{if $seminar.participantsNumber > 0}Anzahl Teilnehmer: {$seminar.participantsNumber}{/if}' . "\n\n";

            $text .= 'Veranstaltungsort' . "\n";
            $text .= '{$fvSeminarVenue.name} ({$fvSeminarVenue.deliveryStreet}, {$fvSeminarVenue.deliveryZipcode} {$fvSeminarVenue.deliveryCity})' . "\n\n";

            $text .= 'Anprechpartner' . "\n";
            $text .= '{foreach $fvSeminarContacts as $contact}';
            $text .= ' - {if $contact.salutation === "mr"}Herr{elseif $contact.salutation === "ms"}Frau{/if}';
            $text .= '{$contact.firstname} {$contact.lastname}';
            $text .= '{if $contact.phone|strlen > 1}, Tel. {$contact.phone}{/if}';
            $text .= '{if $contact.mobile|strlen > 1}, Handy {$contact.mobile}{/if}';
            $text .= '{if $contact.email|strlen > 1}, E-Mail {$contact.email}{/if}' . "\n";
            $text .= '{/foreach}' . "\n\n";
			
            $text .= 'Ihre Daten' . "\n";
            $text .= '{if $participantSalutation === "mr"}Herr{elseif $participantSalutation === "ms"}Frau{/if} {$participantFirstname} {$participantLastname}' . "\n";
            $text .= 'E-Mail: {$participantEmail}' . "\n";
            $text .= 'Telefon: {$participantPhone}' . "\n";
            $text .= 'Geburtsort: {$participantBirthplace}' . "\n";
            $text .= '{if $participantBirthday}Geburtsdatum: {$participantBirthday|date_format:"%d.%m.%Y"}{/if}' . "\n\n";

            $html = '<div style="font-family:arial; font-size:12px;">{include file="string:{config name=emailheaderhtml}"}<br/><br/><p>' . nl2br($text) . '</p>{include file="string:{config name=emailfooterhtml}"}</div>';
            $plain = '{include file="string:{config name=emailheaderplain}"}' . "\n\n" . $text . "\n" . '{include file="string:{config name=emailfooterplain}"}';

            $mail = new Mail();
            $mail->setName(ConstantsProvider::SEMINAR_PARTICIPATION_MAIL_TEMPLATE)
                ->setFromMail('{config name=mail}')
                ->setFromName('{config name=shopName}')
                ->setSubject('{config name=shopName}: Teilnahmebestätigung Seminar {$seminarTitle}')
                ->setContext(array())
                ->setContentHtml($html)
                ->setContent($plain)
                ->setIsHtml(true)
                ->setMailtype(Mail::MAILTYPE_SYSTEM);

            $this->models->persist($mail);
            $this->models->flush();
        }
    }

    /**
     * Mail-Template fuer die Benachrichtigung ueber neue Kunden-Dokumente
     * (der PDF-Anhang wird vom Versand-Job ergaenzt).
     */
    private function createTemplateMailCustomerDocument(): void
    {
        $mail = $this->models->getRepository('Shopware\Models\Mail\Mail')->findOneBy(array(
            'name' => ConstantsProvider::DOCUMENT_MAIL_TEMPLATE
        ));

        if (is_null($mail)) {
            $text = 'Sehr geehrte';
            $text .= '{if $customerSalutation === "mr"}r Herr{elseif $customerSalutation === "ms"} Frau{/if}';
            $text .= '{if $customerSalutation === "mr" || $customerSalutation === "ms"}';
            $text .= ' {$customerLastname}{/if},' . "\n\n";

            $text .= 'Ein neues Dokument wurde fuer Ihren Kunden-Account generiert.' . "\n";
            $text .= 'Kundennummer: {$customerNumber}' . "\n";
            $text .= '{if $documentType}Dokumenttyp: {$documentType}{/if}';
            $text .= '{if $seminarNr} (Seminar-Nr. {$seminarNr}){/if}' . "\n";
            $text .= 'Datei: {$fileName}' . "\n\n";

            $text .= 'Das Dokument ist als Anhang dieser E-Mail beigefügt';
            $text .= ' und steht Ihnen zusätzlich in Ihrem Kundenbereich';
            $text .= ' (Downloads) bereit.' . "\n\n";

            $text .= 'Mit freundlichen Grüßen' . "\n";
            $text .= 'Ihr {config name=shopName} Team';

            $html = '<div style="font-family:arial; font-size:12px;">{include file="string:{config name=emailheaderhtml}"}<br/><br/><p>' . nl2br($text) . '</p>{include file="string:{config name=emailfooterhtml}"}</div>';
            $plain = '{include file="string:{config name=emailheaderplain}"}' . "\n\n" . $text . "\n" . '{include file="string:{config name=emailfooterplain}"}';

            $mail = new Mail();
            $mail->setName(ConstantsProvider::DOCUMENT_MAIL_TEMPLATE)
                ->setFromMail('{config name=mail}')
                ->setFromName('{config name=shopName}')
                ->setSubject('{config name=shopName}: Neues Dokument für Sie')
                ->setContext(array())
                ->setContentHtml($html)
                ->setContent($plain)
                ->setIsHtml(true)
                ->setMailtype(Mail::MAILTYPE_SYSTEM);

            $this->models->persist($mail);
            $this->models->flush();
        }
    }

    private function createLogFolders(): bool
    {
        clearstatcache();

        if (!is_dir($this->logDir)) {
            return false;
        }

        $pluginLogDir = $this->logDir . '/' . ConstantsProvider::PLUGIN_LOG_DIR;
        $addressImportLogDir = $this->logDir . '/' . ConstantsProvider::ADDRESS_IMPORT_LOG_DIR;
        $contactImportLogDir = $this->logDir . '/' . ConstantsProvider::CONTACT_IMPORT_LOG_DIR;
        $cateringImportLogDir = $this->logDir . '/' . ConstantsProvider::CATERING_IMPORT_LOG_DIR;
        $cateringTranslationImportLogDir = $this->logDir . '/' . ConstantsProvider::CATERING_TRANSLATION_IMPORT_LOG_DIR;
        $seminarImportLogDir = $this->logDir . '/' . ConstantsProvider::SEMINAR_IMPORT_LOG_DIR;
        $seminarAddressImportLogDir = $this->logDir . '/' . ConstantsProvider::SEMINAR_ADDRESS_IMPORT_LOG_DIR;
        $seminarAddressTranslationImportLogDir = $this->logDir . '/' . ConstantsProvider::SEMINAR_ADDRESS_TRANSLATION_IMPORT_LOG_DIR;
        $seminarContactImportLogDir = $this->logDir . '/' . ConstantsProvider::SEMINAR_CONTACT_IMPORT_LOG_DIR;
        $seminarTranslationImportLogDir = $this->logDir . '/' . ConstantsProvider::SEMINAR_TRANSLATION_IMPORT_LOG_DIR;
        $stockImportLogDir = $this->logDir . '/' . ConstantsProvider::STOCK_IMPORT_LOG_DIR;

        if (!is_dir($pluginLogDir) && !mkdir($pluginLogDir, 0777)) {
            return false;
        }

        if (!is_dir($addressImportLogDir) && !mkdir($addressImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($contactImportLogDir) && !mkdir($contactImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($cateringImportLogDir) && !mkdir($cateringImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($cateringTranslationImportLogDir) && !mkdir($cateringTranslationImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($seminarImportLogDir) && !mkdir($seminarImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($seminarAddressImportLogDir) && !mkdir($seminarAddressImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($seminarAddressTranslationImportLogDir) && !mkdir($seminarAddressTranslationImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($seminarContactImportLogDir) && !mkdir($seminarContactImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($seminarTranslationImportLogDir) && !mkdir($seminarTranslationImportLogDir, 0777)) {
            return false;
        }
        if (!is_dir($stockImportLogDir) && !mkdir($stockImportLogDir, 0777)) {
            return false;
        }

        $documentLogDir = $this->logDir . '/' . ConstantsProvider::DOCUMENT_LOG_DIR;
        if (!is_dir($documentLogDir) && !mkdir($documentLogDir, 0777)) {
            return false;
        }

        return true;
    }
}
