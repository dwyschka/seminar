<?php

declare(strict_types=1);

namespace FvSeminar\Repository\Seminar;

use Doctrine\DBAL\Driver\Exception;
use Shopware\Components\Model\ModelRepository;

class SeminarRepository extends ModelRepository
{
    public function findSeminarsByNumber(string $orderNumber, int $clientNr, int $organizerNr = 0): array
    {
        $criteria = [
            'olClientNr' => $clientNr,
            'articleNumber' => $orderNumber,
            'active' => 1
        ];

        if ($organizerNr > 0) {
            $criteria['olOrganizerAddressNr'] = $organizerNr;
        }

        return $this->findBy($criteria, ['startDate' => 'ASC']);
    }

    public function findOrganizersByNumber(string $orderNumber, int $clientNr, int $seminarNr = 0): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('seminarAddress.ol_address_nr AS olAddressNr')
            ->addSelect('seminarAddress.name AS name')
            ->addSelect('seminarAddress.name_additional AS nameAdditional')
            ->addSelect('seminarAddress.delivery_additional AS deliveryAdditional')
            ->addSelect('seminarAddress.delivery_street AS deliveryStreet')
            ->addSelect('seminarAddress.delivery_zipcode AS deliveryZipcode')
            ->addSelect('seminarAddress.delivery_city AS deliveryCity')
            ->addSelect('seminarAddress.delivery_country_id AS deliveryCountryId')
            ->addSelect('country.countryname AS deliveryCountryName')
            ->addSelect('country.countryiso AS deliveryCountryIso')
            ->from('fv_seminar_address', 'seminarAddress')
            ->leftJoin(
                'seminarAddress',
                'fv_seminar',
                'seminar',
                'seminar.ol_organizer_address_nr = seminarAddress.ol_address_nr'
            )
            ->leftJoin(
                'seminarAddress',
                's_core_countries',
                'country',
                'seminarAddress.delivery_country_id = country.id'
            )
            ->where('seminar.article_number = :orderNumber')
            ->andWhere('seminar.ol_client_nr = :clientNr')
            ->andWhere('seminarAddress.ol_client_nr = :clientNr')
            ->orderBy('seminarAddress.name', 'ASC')
            ->groupBy('seminarAddress.ol_address_nr')
            ->andWhere('seminar.active = 1')
            ->andWhere('seminarAddress.organizer = 1')
            ->setParameter(':orderNumber', $orderNumber)
            ->setParameter(':clientNr', $clientNr);

        if ($seminarNr > 0) {
            $builder
                ->andWhere('seminar.ol_seminar_nr = :olSeminarNr')
                ->setParameter(':olSeminarNr', $seminarNr);
        }

        $statement = $builder->execute();

        return $statement->fetchAllAssociative();
    }

    public function findAccommodationsBySeminarNumber(int $seminarNr, int $clientNr, int $localeId): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('seminarAddress.ol_address_nr AS olAddressNr')
            ->addSelect('seminarAddress.name AS name')
            ->addSelect('seminarAddress.name_additional AS nameAdditional')
            ->addSelect('seminarAddress.delivery_additional AS deliveryAdditional')
            ->addSelect('seminarAddress.delivery_street AS deliveryStreet')
            ->addSelect('seminarAddress.delivery_zipcode AS deliveryZipcode')
            ->addSelect('seminarAddress.delivery_city AS deliveryCity')
            ->addSelect('seminarAddress.delivery_country_id AS deliveryCountryId')
            ->addSelect('country.countryname AS deliveryCountryName')
            ->addSelect('country.countryiso AS deliveryCountryIso')
            ->addSelect('seminarAddressAssignment.article_number AS articleNumber')
            ->addSelect('seminarAddressAssignmentTranslation.description AS description')
            ->addSelect('seminarAddressAssignmentTranslation.description_html AS descriptionHtml')
            ->from('fv_seminar_address', 'seminarAddress')
            ->leftJoin(
                'seminarAddress',
                'fv_seminar_address_assignment',
                'seminarAddressAssignment',
                'seminarAddressAssignment.ol_address_nr = seminarAddress.ol_address_nr'
            )
            ->leftJoin(
                'seminarAddressAssignment',
                'fv_seminar_address_assignment_translation',
                'seminarAddressAssignmentTranslation',
                'seminarAddressAssignment.ol_seminar_address_nr = seminarAddressAssignmentTranslation.ol_seminar_address_nr
                          AND seminarAddressAssignmentTranslation.locale_id = :localeId'
            )
            ->leftJoin(
                'seminarAddress',
                's_core_countries',
                'country',
                'seminarAddress.delivery_country_id = country.id'
            )
            ->where('seminarAddressAssignment.ol_seminar_nr = :olSeminarNr')
            ->andWhere('seminarAddress.ol_client_nr = :clientNr')
            ->andWhere('seminarAddressAssignment.ol_client_nr = :clientNr')
            ->orderBy('seminarAddress.name', 'ASC')
            ->groupBy('seminarAddress.ol_address_nr')
            ->andWhere('seminarAddress.accommodation = 1')
            ->setParameter(':localeId', $localeId)
            ->setParameter(':olSeminarNr', $seminarNr)
            ->setParameter(':clientNr', $clientNr);

        $statement = $builder->execute();

        return $statement->fetchAllAssociative();
    }

    public function findCateringsBySeminarNumber(int $seminarNr, int $clientNr, int $localeId): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('catering.ol_catering_nr AS olCateringNr')
            ->addSelect('catering.article_number AS articleNumber')
            ->addSelect('cateringTranslation.description AS description')
            ->addSelect('cateringTranslation.description_html AS descriptionHtml')
            ->from('fv_seminar_catering', 'catering')
            ->leftJoin(
                'catering',
                'fv_seminar_catering_translation',
                'cateringTranslation',
                'catering.ol_catering_nr = cateringTranslation.ol_catering_nr
                          AND cateringTranslation.locale_id = :localeId'
            )
            ->where('catering.ol_seminar_nr = :olSeminarNr')
            ->andWhere('catering.ol_client_nr = :clientNr')
            ->orderBy('cateringTranslation.description', 'ASC')
            ->groupBy('catering.ol_catering_nr')
            ->setParameter(':localeId', $localeId)
            ->setParameter(':olSeminarNr', $seminarNr)
            ->setParameter(':clientNr', $clientNr);

        $statement = $builder->execute();

        return $statement->fetchAllAssociative();
    }

    public function findStockBySeminarNr($seminarNr, $clientNr): int
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('in_stock')
            ->from('fv_seminar_stock')
            ->where('ol_seminar_nr = :olSeminarNr')
            ->setParameter(':olSeminarNr', $seminarNr);

        $statement = $builder->execute();

        return (int)$statement->fetchOne();
    }

    public function isSeminarBuyable($seminarNr, $clientNr): bool
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('seminar.id AS seminarId')
            ->from('fv_seminar ', 'seminar')
            ->leftJoin(
                'seminar',
                'fv_seminar_stock',
                'seminarStock',
                'seminar.ol_seminar_nr = seminarStock.ol_seminar_nr'
            )
            ->where('seminar.active = 1')
            ->andWhere('date_format(seminar.registration_end, "%Y-%m-%d") >= CURDATE()')
            ->andWhere('seminarStock.in_stock > 0')
            ->andWhere('seminar.ol_seminar_nr = :olSeminarNr')
            ->andWhere('seminar.ol_client_nr = :clientNr')
            ->setParameter(':olSeminarNr', $seminarNr)
            ->setParameter(':clientNr', $clientNr);

        $statement = $builder->execute();

        return (bool)$statement->fetchOne();
    }

    public function findContactsBySeminarNumber(int $seminarNr, int $clientNr): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('seminarContact.ol_address_nr AS olAddressNr')
            ->addSelect('seminarContact.ol_contact_nr AS olContactNr')
            ->addSelect('seminarContact.salutation AS salutation')
            ->addSelect('seminarContact.firstname AS firstname')
            ->addSelect('seminarContact.lastname AS lastname')
            ->addSelect('seminarContact.phone AS phone')
            ->addSelect('seminarContact.mobile AS mobile')
            ->addSelect('seminarContact.email AS email')
            ->addSelect('seminarContact.contact_person AS contactPerson')
            ->addSelect('seminarContact.instructor AS instructor')
            ->addSelect('seminarContactAssignment.type AS contactType')
            ->from('fv_seminar_contact', 'seminarContact')
            ->leftJoin(
                'seminarContact',
                'fv_seminar_contact_assignment',
                'seminarContactAssignment',
                'seminarContactAssignment.ol_contact_nr = seminarContact.ol_contact_nr'
            )
            ->where('seminarContactAssignment.ol_seminar_nr = :olSeminarNr')
            ->andWhere('seminarContact.ol_client_nr = :clientNr')
            ->andWhere('seminarContactAssignment.ol_client_nr = :clientNr')
            ->andWhere('seminarContact.contact_person = 1')
            ->orderBy('seminarContact.lastname', 'ASC')
            ->groupBy('seminarContact.ol_contact_nr')
            ->setParameter(':olSeminarNr', $seminarNr)
            ->setParameter(':clientNr', $clientNr);


        $statement = $builder->execute();

        return $statement->fetchAllAssociative();
    }

    public function findInstructorsBySeminarNumber(int $seminarNr, int $clientNr): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('seminarContact.ol_address_nr AS olAddressNr')
            ->addSelect('seminarContact.ol_contact_nr AS olContactNr')
            ->addSelect('seminarContact.salutation AS salutation')
            ->addSelect('seminarContact.firstname AS firstname')
            ->addSelect('seminarContact.lastname AS lastname')
            ->addSelect('seminarContact.phone AS phone')
            ->addSelect('seminarContact.mobile AS mobile')
            ->addSelect('seminarContact.email AS email')
            ->addSelect('seminarContact.contact_person AS contactPerson')
            ->addSelect('seminarContact.instructor AS instructor')
            ->addSelect('seminarContactAssignment.type AS contactType')
            ->from('fv_seminar_contact', 'seminarContact')
            ->leftJoin(
                'seminarContact',
                'fv_seminar_contact_assignment',
                'seminarContactAssignment',
                'seminarContactAssignment.ol_contact_nr = seminarContact.ol_contact_nr'
            )
            ->where('seminarContactAssignment.ol_seminar_nr = :olSeminarNr')
            ->andWhere('seminarContact.ol_client_nr = :clientNr')
            ->andWhere('seminarContactAssignment.ol_client_nr = :clientNr')
            ->andWhere('seminarContact.instructor = 1')
            ->orderBy('seminarContact.lastname', 'ASC')
            ->groupBy('seminarContact.ol_contact_nr')
            ->setParameter(':olSeminarNr', $seminarNr)
            ->setParameter(':clientNr', $clientNr);


        $statement = $builder->execute();

        return $statement->fetchAllAssociative();
    }

    public function findContactsBySeminarNumberInstr(int $seminarNr, int $clientNr): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();
        $builder
            ->addSelect('seminarContact.ol_address_nr AS olAddressNr')
            ->addSelect('seminarContact.ol_contact_nr AS olContactNr')
            ->addSelect('seminarContact.salutation AS salutation')
            ->addSelect('seminarContact.firstname AS firstname')
            ->addSelect('seminarContact.lastname AS lastname')
            ->addSelect('seminarContact.phone AS phone')
            ->addSelect('seminarContact.mobile AS mobile')
            ->addSelect('seminarContact.email AS email')
            ->addSelect('seminarContact.contact_person AS contactPerson')
            ->addSelect('seminarContact.instructor AS instructor')
            ->addSelect('seminarContactAssignment.type AS contactType')
            ->from('fv_seminar_contact', 'seminarContact')
            ->leftJoin(
                'seminarContact',
                'fv_seminar_contact_assignment',
                'seminarContactAssignment',
                'seminarContactAssignment.ol_contact_nr = seminarContact.ol_contact_nr'
            )
            ->where('seminarContactAssignment.ol_seminar_nr = :olSeminarNr')
            ->andWhere('seminarContact.ol_client_nr = :clientNr')
            ->andWhere('seminarContactAssignment.ol_client_nr = :clientNr')
            ->andWhere('seminarContact.instructor = 1')
            ->orderBy('seminarContact.lastname', 'ASC')
            ->groupBy('seminarContact.ol_contact_nr')
            ->setParameter(':olSeminarNr', $seminarNr)
            ->setParameter(':clientNr', $clientNr);


        $statement = $builder->execute();

        return $statement->fetchAllAssociative();
    }

    public function getAllSeminarsWithNearestDate(): array
    {
        $builder = $this->getEntityManager()->getConnection()->createQueryBuilder();

        $subQuery = $this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select('s.article_number, s.start_date, ROW_NUMBER() OVER (PARTITION BY s.article_number ORDER BY ABS(DATEDIFF(CURRENT_DATE(), s.start_date))) as rn')
            ->from('fv_seminar', 's');

        $query = $builder
            ->select('t.article_number, t.start_date')
            ->from('(' . $subQuery->getSQL() . ')', 't')
            ->where('t.rn = 1');

        $result = $builder->execute();

        return $result->fetchAllAssociative();
    }
}
