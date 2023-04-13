<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AbstractUser;

/**
 * Generates a CSV file with a single line for a single user
 *
 * @package App\Services
 */
class CsvService
{
    protected const CUSTOMER_ID = 9550;
    protected const PRODUCT_TYPE = 'DEL ID CHECK';
    protected const PRODUCT_STATUS = 'VAA';
    protected const ORDER_CONTACT = 'Ministerie van VWS';
    protected const AUTHORISATION = 'Machtiging niet toegestaan';
    protected const QUANTITY = 1;

    public function generate(AbstractUser $user): string
    {
        $data = [
            'location' => '',
            'street' => '',
            'housenr' => '',
            'zipcode' => '',
            'city' => '',
            'country' => '',
            'phone' => '',
        ];
        $data = array_merge($data, $user->address ?? []);

        $fields = [
            'orderReference' => $user->ampcode ?? '',
            'orderDate' => now()->format('d-m-y'),
            'deliveryName2' => $user->name,
            'deliveryEmail' => $user->email,
            'deliveryTel' => $data['phone'],
            'deliveryAddress' => $data['street'],
            'deliveryHouseNbr' => $data['housenr'],
            'deliveryPostcode' => $data['zipcode'],
            'deliveryCity' => $data['city'],
            'opdrachtgever' => self::ORDER_CONTACT,
            'orderContact' => self::ORDER_CONTACT,
            'orderType' => self::PRODUCT_TYPE,
            'customerID' => self::CUSTOMER_ID,
            'status' => self::PRODUCT_STATUS,
            'quantity' => self::QUANTITY,
            'authorisation' => self::AUTHORISATION,
        ];

        $file = fopen('php://memory', 'r+');
        if ($file === false) {
            throw new \Exception("Cannot create CSV file");
        }

        fputcsv($file, array_keys($fields));
        fputcsv($file, $fields);

        rewind($file);
        $csv = stream_get_contents($file);
        fclose($file);

        return is_string($csv) ? $csv : "";
    }
}
