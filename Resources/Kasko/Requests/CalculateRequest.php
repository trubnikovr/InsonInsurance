<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Requests;

use App\Integrations\Contracts\ResourceRequest;

class CalculateRequest implements ResourceRequest
{
    public function __construct(
        public int   $complId,
        public string $year,
    ){}

    public function toArray(): array
    {
        return [
            "compl_id" => $this->complId,
            "year_of_car" => intval($this->year)
        ];
    }

    /**
     * @return $this
     */
    public function validated(): static
    {
        return $this;
    }

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }
}
