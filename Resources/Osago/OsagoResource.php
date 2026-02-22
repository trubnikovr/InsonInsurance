<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\InsonInsuranceService;
use App\Integrations\InsonInsurance\Resources\Osago\Requests\CalculatorRequest;
use App\Integrations\InsonInsurance\Resources\Osago\Requests\CreateContractRequest;
use App\Integrations\InsonInsurance\Resources\Osago\Requests\PaymentRequest;
use App\Integrations\InsonInsurance\Resources\Osago\Responses\CalculatorResponse;
use App\Integrations\InsonInsurance\Resources\Osago\Responses\CheckPolicyResponse;
use App\Integrations\InsonInsurance\Resources\Osago\Responses\CreateContractResponse;
use App\Integrations\InsonInsurance\Resources\Osago\Responses\GetFileResponse;
use App\Integrations\InsonInsurance\Resources\Osago\Responses\PaymentResponse;
use Illuminate\Support\Facades\Log;

class OsagoResource
{
    public function __construct(
        private readonly InsonInsuranceService $service,
    ){}

    /**
     * @param ResourceRequest|PaymentRequest $request
     * @return PaymentResponse
     */
    public function payment(ResourceRequest|PaymentRequest $request): PaymentResponse
    {
        $response = $this->service->put(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.osago.baseUrl')
                ),
            url: "/v1/osago/contract/payment",
            payload: $request->toArray()
        );

        return PaymentResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|CreateContractRequest $request
     * @return CreateContractResponse
     */
    public function create(ResourceRequest|CreateContractRequest $request): CreateContractResponse
    {
//        Log::info(print_r([
//            'url' => "/v1/osago/contract",
//            'base_url' => config('services.inson.osago.baseUrl'),
//            'payload' => $request->toArray(),
//            'headers' => $this->service->buildRequestWithBasicAuth()->getOptions()['headers'] ?? [],
//        ], true));
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.osago.baseUrl')
                ),
            url: "/v1/osago/contract",
            payload: $request->toArray()
        );

        return CreateContractResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|CalculatorRequest $request
     * @return CalculatorResponse
     */
    public function calculate(ResourceRequest|CalculatorRequest $request): CalculatorResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.osago.baseUrl')
                ),
            url: "/v1/osago/calculator",
            payload: $request->toArray()
        );

        return CalculatorResponse::fromArray(data: $response->json());
    }

    /**
     * @param string $id
     * @return GetFileResponse
     */
    public function getFile(string $id): GetFileResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.osago.baseUrl')
                ),
            url: "/v1/osago/file",
            query: ['id' => $id]
        );

        return new GetFileResponse($response);
    }

    /**
     * @param int $contractId
     * @return CheckPolicyResponse
     */
    public function checkPolicy(int $contractId): CheckPolicyResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.osago.baseUrl')
                ),
            url: "/v1/osago/contract/policy-check",
            query: ['contractId' => $contractId]
        );

        return CheckPolicyResponse::fromArray(data: $response->json());
    }
}
