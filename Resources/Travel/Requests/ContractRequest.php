<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Requests;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\DataObjects\Travel\ApplicantDTO;
use App\Integrations\InsonInsurance\DataObjects\Travel\DetailsDTO;
use App\Integrations\InsonInsurance\DataObjects\Travel\TravelerData;

class ContractRequest implements ResourceRequest
{
    public function __construct(
        public readonly ApplicantDTO $applicant,
        public readonly DetailsDTO $details,
        public readonly array $travelers,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'applicant' => $this->applicant->toArray(),
            'details' => $this->details->toArray(),
            'travelers' => array_map(fn (TravelerData $traveler) => $traveler->toArray(), $this->travelers),
        ];
    }

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }

    public function validated(): static
    {
        // TODO: Implement validated() method.
    }
}
