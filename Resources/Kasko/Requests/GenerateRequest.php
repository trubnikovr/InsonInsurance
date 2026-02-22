<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Requests;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\DataObjects\Kasko\Insurant;
use App\Integrations\InsonInsurance\DataObjects\Kasko\Vehicle;
use Carbon\Carbon;

class GenerateRequest implements ResourceRequest
{
    /**
     * @param Insurant $insurant
     * @param Vehicle $vehicle
     * @param Carbon $contractBegin
     * @param int $insurancePlans
     * @param int $insurancePremium
     */
    public function __construct(
        private readonly Insurant $insurant,
        private readonly Vehicle  $vehicle,
        private readonly Carbon   $contractBegin,
        private readonly int      $insurancePlans,
        private readonly int      $insurancePremium
    ) {}

    /**
     * @param array $data
     * @return GenerateRequest
     */
    public static function fromArray(array $data): GenerateRequest
    {
        $insurant = Insurant::fromArray($data['insurant']);
        $vehicle = Vehicle::fromArray($data['vehicle']);

        return new self(
            insurant: $insurant,
            vehicle: $vehicle,
            contractBegin: Carbon::make($data['contract_begin']),
            insurancePlans: intval($data['insurance_plans']),
            insurancePremium: intval($data['insurance_premia']),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'insurant' => $this->insurant->toArray(),
            'vehicle' => $this->vehicle->toArray(),
            'contract_begin' => $this->contractBegin->format('d.m.Y'),
            'insurance_plan' => $this->insurancePlans,
            'insurance_premia' => $this->insurancePremium,
        ];
    }

    /**
     * @return $this
     */
    public function validated(): static
    {
        return $this;
    }
}
