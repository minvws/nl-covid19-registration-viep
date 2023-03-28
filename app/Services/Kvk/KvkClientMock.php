<?php

declare(strict_types=1);

namespace App\Services\Kvk;

class KvkClientMock implements KvkClientInterface
{
    protected array $testData = [
        "kvkNummer" => "90006577",
        "indNonMailing" => "Ja",
        "naam" => "Test BV 1000 Vestigingen",
        "formeleRegistratiedatum" => "20170519",
        "materieleRegistratie" => [
            "datumAanvang" => "20170519"
        ],
        "totaalWerkzamePersonen" => 3,
        "statutaireNaam" => "Test BV StatutaireNaam 1000",
        "handelsnamen" => [
            [
                "naam" => "Handelsnaam 489",
                "volgorde" => 0
            ]
        ],
        "sbiActiviteiten" => [
            [
                "sbiCode" => "0170",
                "sbiOmschrijving" => "Jacht",
                "indHoofdactiviteit" => "Ja"
            ]
        ],
        "links" => [
            [
                "rel" => "self",
                "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577"
            ],
            [
                "rel" => "vestigingen",
                "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577/vestigingen"
            ]
        ],
        "_embedded" => [
            "hoofdvestiging" => [
                "vestigingsnummer" => "990001001924",
                "kvkNummer" => "90006577",
                "formeleRegistratiedatum" => "20170519",
                "materieleRegistratie" => [
                    "datumAanvang" => "20170519"
                ],
                "eersteHandelsnaam" => "Handelsnaam 489",
                "indHoofdvestiging" => "Ja",
                "indCommercieleVestiging" => "Ja",
                "totaalWerkzamePersonen" => 3,
                "adressen" => [
                    [
                        "type" => "correspondentieadres",
                        "indAfgeschermd" => "Nee",
                        "volledigAdres" => "Watermolenlaan 1             3440AD Woerden         ",
                        "straatnaam" => "Postbus",
                        "postcode" => "1000AE",
                        "postbusnummer" => 200,
                        "plaats" => "Rommeldam",
                        "land" => "Nederland"
                    ],
                    [
                        "type" => "bezoekadres",
                        "indAfgeschermd" => "Nee",
                        "volledigAdres" => "Kippenhok 1581346628486 4794             4794QQ Nieuwerbrug         ",
                        "straatnaam" => "Brinkerinckbaan",
                        "huisnummer" => 3,
                        "postcode" => "7431BX",
                        "plaats" => "Diepenveen",
                        "land" => "Nederland"
                    ]
                ],
                "links" => [
                    [
                        "rel" => "self",
                        "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577/hoofdvestiging"
                    ],
                    [
                        "rel" => "vestigingen",
                        "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577/vestigingen"
                    ],
                    [
                        "rel" => "basisprofiel",
                        "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577"
                    ],
                    [
                        "rel" => "vestigingsprofiel",
                        "href" => "https://api.kvk.nl/test/api/v1/vestigingsprofielen/990001001924"
                    ]
                ]
            ],
            "eigenaar" => [
                "rsin" => "857587985",
                "rechtsvorm" => "Besloten vennootschap",
                "uitgebreideRechtsvorm" => "Besloten vennootschap",
                "links" => [
                    [
                        "rel" => "self",
                        "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577/eigenaar"
                    ],
                    [
                        "rel" => "basisprofiel",
                        "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577"
                    ]
                ]
            ]
        ],
        "branches" => [
            "kvkNummer" => "90006577",
            "aantalCommercieleVestigingen" => 5,
            "aantalNietCommercieleVestigingen" => 0,
            "totaalAantalVestigingen" => 5,
            "vestigingen" => [
                [
                    "vestigingsnummer" => "990001001924",
                    "eersteHandelsnaam" => "Handelsnaam 489",
                    "indHoofdvestiging" => "Ja",
                    "indAdresAfgeschermd" => "Nee",
                    "indCommercieleVestiging" => "Ja",
                    "volledigAdres" => "Kippenhok 1581346628486 4794             4794QQ Nieuwerbrug         ",
                    "links" => [
                        [
                            "rel" => "self",
                            "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577/hoofdvestiging"
                        ],
                        [
                            "rel" => "vestigingsprofiel",
                            "href" => "https://api.kvk.nl/test/api/v1/vestigingsprofielen/990001001924"
                        ]
                    ]
                ],
                [
                    "vestigingsnummer" => "990000998283",
                    "eersteHandelsnaam" => "Handelsnaam 159",
                    "indHoofdvestiging" => "Nee",
                    "indAdresAfgeschermd" => "Nee",
                    "indCommercieleVestiging" => "Ja",
                    "volledigAdres" => "Kippenhok 1581346628486 4794             4794QQ Nieuwerbrug         ",
                    "links" => [
                        [
                            "rel" => "vestigingsprofiel",
                            "href" => "https://api.kvk.nl/test/api/v1/vestigingsprofielen/990000998283"
                        ]
                    ]
                ],
                [
                    "vestigingsnummer" => "990000999131",
                    "eersteHandelsnaam" => "Handelsnaam 236",
                    "indHoofdvestiging" => "Nee",
                    "indAdresAfgeschermd" => "Nee",
                    "indCommercieleVestiging" => "Ja",
                    "volledigAdres" => "Kippenhok 1581346628486 4794             4794QQ Nieuwerbrug         ",
                    "links" => [
                        [
                            "rel" => "vestigingsprofiel",
                            "href" => "https://api.kvk.nl/test/api/v1/vestigingsprofielen/990000999131"
                        ]
                    ]
                ],
                [
                    "vestigingsnummer" => "990001000839",
                    "eersteHandelsnaam" => "Handelsnaam 391",
                    "indHoofdvestiging" => "Nee",
                    "indAdresAfgeschermd" => "Nee",
                    "indCommercieleVestiging" => "Ja",
                    "volledigAdres" => "Kippenhok 1581346628486 4794             4794QQ Nieuwerbrug         ",
                    "links" => [
                        [
                            "rel" => "vestigingsprofiel",
                            "href" => "https://api.kvk.nl/test/api/v1/vestigingsprofielen/990001000839"
                        ]
                    ]
                ],
                [
                    "vestigingsnummer" => "990000997198",
                    "eersteHandelsnaam" => "Handelsnaam 59",
                    "indHoofdvestiging" => "Nee",
                    "indAdresAfgeschermd" => "Nee",
                    "indCommercieleVestiging" => "Ja",
                    "volledigAdres" => "Kippenhok 1581346628486 4794             4794QQ Nieuwerbrug         ",
                    "links" => [
                        [
                            "rel" => "vestigingsprofiel",
                            "href" => "https://api.kvk.nl/test/api/v1/vestigingsprofielen/990000997198"
                        ]
                    ]
                ]
            ],
            "links" => [
                [
                    "rel" => "self",
                    "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577/vestigingen"
                ],
                [
                    "rel" => "basisprofiel",
                    "href" => "https://api.kvk.nl/test/api/v1/basisprofielen/90006577"
                ]
            ]
        ]
    ];

    /**
     * Query the KVK register for the given kvk number.
     *
     * @param string $kvkNumber
     * @param bool $includeBranches
     *
     * @return null|array
     */
    public function getProfile(string $kvkNumber, bool $includeBranches = false): ?array
    {
        return $this->testData;
    }
}
