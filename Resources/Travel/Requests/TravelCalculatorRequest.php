<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Requests;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\DataObjects\Travel\TravelerCalculatorData;

class TravelCalculatorRequest implements ResourceRequest
{
    public function __construct(
        public readonly int $program_type,
        public readonly int $travel_days,
        public readonly int $multi_day_type,
        public readonly int $travel_type,
        public readonly int $activity_type,
        public readonly int $group_type,
        public readonly array $travelers,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'program_type' => $this->program_type,
            'travel_days' => $this->travel_days,
            'multi_day_type' => $this->multi_day_type,
            'travel_type' => $this->travel_type,
            'activity_type' => $this->activity_type,
            'group_type' => $this->group_type,
            'travelers' => array_map(fn (TravelerCalculatorData $traveler) => $traveler->toArray(), $this->travelers),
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
