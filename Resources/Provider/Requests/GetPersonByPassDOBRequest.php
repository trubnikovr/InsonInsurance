<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;
use Illuminate\Support\Carbon;

class GetPersonByPassDOBRequest implements ResourceRequest
{
    public function __construct(
        public readonly ?string $birthDate,
        public readonly string $passportSeries,
        public readonly string $passportNumber,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'birthDate' => $this->birthDate ? Carbon::make($this->birthDate)->format('Y-m-d') : null,
            'passportSeries' => $this->passportSeries,
            'passportNumber' => $this->passportNumber,
        ];
    }

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }

    public function validated(): static
    {
        return $this;
    }
}
