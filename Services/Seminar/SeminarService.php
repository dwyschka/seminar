<?php

declare(strict_types=1);

namespace FvSeminar\Services\Seminar;

use Doctrine\ORM\EntityRepository;
use FvSeminar\Models\Address\Address;
use FvSeminar\Models\Seminar\Seminar;
use FvSeminar\Models\Seminar\SeminarTranslation;
use FvSeminar\Repository\Seminar\SeminarRepository;
use Shopware\Components\Model\ModelManager;

class SeminarService
{
    /** @var SeminarRepository  */
    private EntityRepository $seminarRepository;
    private ModelManager $modelManager;

    public function __construct(ModelManager $modelManager)
    {
        $this->seminarRepository = $modelManager->getRepository(Seminar::class);
        $this->modelManager = $modelManager;
    }

    public function getSeminarsByNumber(string $orderNumber, int $clientNr, int $organizerNr = 0): ?array
    {
        return $this->seminarRepository->findSeminarsByNumber($orderNumber, $clientNr, $organizerNr);
    }

    public function getOrganizersByNumber(string $orderNumber, int $clientNr, int $seminarNr = 0): ?array
    {
        return $this->seminarRepository->findOrganizersByNumber($orderNumber, $clientNr, $seminarNr);
    }

    public function getAccommodationsBySeminarNumber(int $seminarNr, int $clientNr, int $localeId): ?array
    {
        return $this->seminarRepository->findAccommodationsBySeminarNumber($seminarNr, $clientNr, $localeId);
    }

    public function getContactsBySeminarNumber(int $seminarNr, int $clientNr): ?array
    {
        return $this->seminarRepository->findContactsBySeminarNumber($seminarNr, $clientNr);
    }

    public function getInstructorsBySeminarNumber(int $seminarNr, int $clientNr): ?array
    {
        return $this->seminarRepository->findInstructorsBySeminarNumber($seminarNr, $clientNr);
    }
    public function getCateringsBySeminarNumber(int $seminarNr, int $clientNr, int $localeId): ?array
    {
        return $this->seminarRepository->findCateringsBySeminarNumber($seminarNr, $clientNr, $localeId);
    }

    public function getStock(int $seminarNr, int $clientNr): ?int
    {
        return $this->seminarRepository->findStockBySeminarNr($seminarNr, $clientNr);
    }

    public function isSeminarBuyable(int $seminarNr, int $clientNr): bool
    {
        return $this->seminarRepository->isSeminarBuyable($seminarNr, $clientNr);
    }

    public function getSeminarByNumberAndOrganizer(int $seminarNr, int $organizerNr, int $clientNr): ?Seminar
    {
        $seminar = $this->seminarRepository->findOneBy([
            'olSeminarNr' => $seminarNr,
            'olOrganizerAddressNr' => $organizerNr,
            'olClientNr' => $clientNr
        ]);

        if ($seminar instanceof Seminar) {
            return $seminar;
        }

        return null;
    }

    public function getSeminarTranslationByNumber(int $seminarNr, int $clientNr): ?SeminarTranslation
    {
        $translation = $this->modelManager->getRepository(SeminarTranslation::class)->findOneBy([
            'olSeminarNr' => $seminarNr,
            'olClientNr' => $clientNr
        ]);

        if ($translation instanceof SeminarTranslation) {
            return $translation;
        }

        return null;
    }

    public function getAddressByNumber(int $addressNr, int $clientNr): ?Address
    {
        $address = $this->modelManager->getRepository(Address::class)->findOneBy([
            'olAddressNr' => $addressNr,
            'olClientNr' => $clientNr
        ]);

        if ($address instanceof Address) {
            return $address;
        }

        return null;
    }
}
