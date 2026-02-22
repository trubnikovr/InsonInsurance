<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;

class Policy implements DataObject
{
    /**
     * @param string|null $series
     * @param string|null $number
     */
    public function __construct(
        public readonly ?string $series,
        public readonly ?string $number,
        public readonly ?string $link,
    ){}

    /**
     * @param array $data
     * @return Policy
     */
    public static function fromArray(array $data): Policy
    {
        return new self(
            series: data_get($data, 'policy_sery', null),
            number: data_get($data, 'policy_number', null),
            link: data_get($data, 'link', null)
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'policy_sery' => $this->series,
            'policy_number' => $this->number,
            'link' => $this->link
        ];
    }
}
