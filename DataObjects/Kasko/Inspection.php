<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;

class Inspection implements DataObject
{
    /**
     * @param string|null $url
     * @param string|null $resultUrl
     */
    public function __construct(
        public readonly ?string $url,
        public readonly ?string       $resultUrl,
    ){}

    /**
     * @param array $data
     * @return Inspection
     */
    public static function fromArray(array $data): Inspection
    {
        return new self(
            url: data_get($data,'inspection_url', null),
            resultUrl: data_get($data,'result_url', null)
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'inspection_url' => $this->url,
            'result_url' => $this->resultUrl
        ];
    }
}
