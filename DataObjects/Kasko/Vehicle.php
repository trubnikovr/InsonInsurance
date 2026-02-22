<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;
use Carbon\Carbon;

class Vehicle implements DataObject
{
    /**
     * @param string $regNumber
     * @param string $techPassportSeria
     * @param string $techPassportNumber
     * @param int $markaId
     * @param int $modelId
     * @param string $modelName
     * @param Carbon $techDate
     * @param int $year
     * @param string $bodyNumber
     * @param string $engineNumber
     * @param int $priceCar
     */
    public function __construct(
        public readonly string $regNumber,
        public readonly string $techPassportSeria,
        public readonly string $techPassportNumber,
        public readonly int $markaId,
        public readonly int $modelId,
        public readonly string $modelName,
        public readonly Carbon $techDate,
        public readonly int $year,
        public readonly string $bodyNumber,
        public readonly string $engineNumber,
        public readonly int $priceCar
    ) {}

    /**
     * @param array $data
     * @return Vehicle
     */
    public static function fromArray(array $data): Vehicle
    {
        return new self(
            regNumber: data_get($data, 'reg_number'),
            techPassportSeria: data_get($data, 'tech_seria'),
            techPassportNumber: data_get($data, 'tech_number'),
            markaId: intval(data_get($data, 'marka_id')),
            modelId: intval(data_get($data, 'model_id')),
            modelName: data_get($data, 'model_name'),
            techDate: Carbon::make(data_get($data, 'tech_date')),
            year: intval(data_get($data, 'year')),
            bodyNumber: data_get($data, 'body_number'),
            engineNumber: data_get($data, 'engine_number'),
            priceCar: intval(data_get($data, 'price_of_car')),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'reg_number' => preg_replace('/\s+/', '', $this->regNumber),
            'tech_seria' => $this->techPassportSeria,
            'tech_number' => $this->techPassportNumber,
            'marka_id' => $this->markaId,
            'model_id' => $this->modelId,
            'model_name' => $this->modelName,
            'tech_date' => $this->techDate->format('d.m.Y'),
            'year' => $this->year,
            'body_number' => $this->bodyNumber,
            'engine_number' => $this->engineNumber,
            'price_of_car' => $this->priceCar,
        ];
    }
}

