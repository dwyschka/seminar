<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

use Shopware\Components\Model\ModelManager;
use Shopware\Models\Country\Country;

class AddressMapper extends Mapper implements MapperInterface
{
    private ModelManager $modelManager;

    public function __construct(ModelManager $models)
    {
        $this->modelManager = $models;
    }

    public function map(array $params): array
    {
        return [
            'olClientNr'            => (int) $params['Mandant'],
            'olAddressNr'           => (int) $params['Adresse'],
            'name'                  => (string) $params['Name1'],
            'nameAdditional'        => (string) ($params['Name2']),
            'deliveryAdditional'    => (string) $params['LieferZusatz'],
            'deliveryStreet'        => (string) $params['LieferStrasse'],
            'deliveryZipcode'       => (string) $params['LieferPLZ'],
            'deliveryCity'          => (string) $params['LieferOrt'],
            'deliveryCountry'       => $this->getCountryByIso((string) $params['LieferLand']),
            'organizer'             => (bool) $params['Ausrichter'],
            'venue'                 => (bool) $params['Veranstaltungsort'],
            'accommodation'         => (bool) $params['Unterkunft']
        ];
    }

    private function getCountryByIso(string $iso): ?Country
    {
        $country = $this->modelManager->getRepository(Country::class)->findOneBy(['iso' => $iso]);

        return ($country instanceof Country) ? $country : null;
    }
}
