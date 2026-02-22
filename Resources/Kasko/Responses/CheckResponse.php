<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Kasko\Inspection;
use App\Integrations\InsonInsurance\DataObjects\Kasko\Policy;
use App\Integrations\InsonInsurance\Enums\ContractStatus;
use Illuminate\Http\Client\Response;

class CheckResponse implements ResourceResponse
{
    public Policy|null $policy;

    public Inspection|null $inspection;

    public ContractStatus $status;

    /**
     * @param Response $response
     */
    public function __construct(Response $response)
    {

        $contract = $response->object()->contract_info;

        $this->status = ContractStatus::from($contract->contract_status);

        $this->policy = $this->status === ContractStatus::GENERATED ? new Policy(
            series: $contract?->polis_seria,
            number: $contract?->polis_number,
            link: null
        ) : null;

        $this->inspection = $contract?->inspection?->result_url ? new Inspection(
            url: $contract?->inspection?->inspection_url,
            resultUrl: $contract?->inspection?->result_url
        ) : null;

    }
}
