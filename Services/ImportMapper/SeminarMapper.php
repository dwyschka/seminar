<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

use FvSeminar\Components\Utils\DateHelper;

class SeminarMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olSeminarNr'           => (int) $params['SeminarID'],
            'olClientNr'            => (int) $params['Mandant'],
            'articleNumber'         => (string) $params['Artikelnummer'],
            'olOrganizerAddressNr'  => (int) $params['AdresseAusrichter'],
            'startDate'             => DateHelper::convertToDateTime($params['Termin']),
            'durationDays'          => (int) $params['DauerInTagen'],
            'olVenueAddressNr'      => (int) $params['AdresseVeranstaltungsort'],
            'participantsNumber'    => (int) $params['AnzahlTeilnehmer'],
            'examArticleNumber'     => (string) $params['ArtikelnummerPruefung'],
            'registrationEnd'       => DateHelper::convertToDateTime($params['Anmeldeschluss']),
            'certificateId'         => (int) $params['ZertifikatID'],
            'priceAdjustment'       => (float) $params['Preisanpassung'],
            'active'                => (bool) $params['Aktiv']
        ];
    }
}
