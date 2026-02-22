<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Travel\CalculatorCurrency;

class CalculatorResponse implements ResourceResponse
{
    public readonly int $result;
    public readonly string $result_message;
    public readonly float $kurs;
    public readonly ?CalculatorCurrency $uzs;
    public readonly ?CalculatorCurrency $usd;

    public function __construct(
        int $result,
        string $result_message,
        float $kurs,
        ?CalculatorCurrency $uzs,
        ?CalculatorCurrency $usd,
    ) {
        $this->result = $result;
        $this->result_message = $result_message;
        $this->kurs = $kurs;
        $this->uzs = $uzs;
        $this->usd = $usd;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            result: $data['result'],
            result_message: $data['result_message'],
            kurs: $data['kurs'],
            uzs: isset($data['uzs']) ? CalculatorCurrency::fromArray($data['uzs']) : null,
            usd: isset($data['usd']) ? CalculatorCurrency::fromArray($data['usd']) : null,
        );
    }
}
