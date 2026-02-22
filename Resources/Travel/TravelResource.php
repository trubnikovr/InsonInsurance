<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\InsonInsuranceService;
use App\Integrations\InsonInsurance\Resources\Travel\Requests\ContractRequest;
use App\Integrations\InsonInsurance\Resources\Travel\Requests\PaymentRequest;
use App\Integrations\InsonInsurance\Resources\Travel\Requests\TravelCalculatorRequest;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\CalculatorResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\ContractResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetPolicyLinkResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetPolicyResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetTravelActivitiesResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetTravelCountriesResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetTravelGroupsResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetTravelMultiDayTypesResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetTravelProgramsResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\GetTravelTypesResponse;
use App\Integrations\InsonInsurance\Resources\Travel\Responses\PaymentResponse;
use Illuminate\Support\Facades\Log;

class TravelResource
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
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/payment",
            payload: $request->toArray()
        );

        return PaymentResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|ContractRequest $request
     * @return ContractResponse
     */
    public function create(ResourceRequest|ContractRequest $request): ContractResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/contract",
            payload: $request->toArray()
        );

        return ContractResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|TravelCalculatorRequest $request
     * @return CalculatorResponse
     */
    public function calculate(ResourceRequest|TravelCalculatorRequest $request): CalculatorResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/calculator",
            payload: $request->toArray()
        );

        return CalculatorResponse::fromArray(data: $response->json());
    }

    /**
     * @return GetTravelTypesResponse
     */
    public function getTravelTypes(): GetTravelTypesResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/types"
        );

        return GetTravelTypesResponse::fromArray(data: $response->json());
    }

    /**
     * @param string|null $countries
     * @return GetTravelProgramsResponse
     */
    public function getTravelPrograms(?string $countries = null): GetTravelProgramsResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/programs",
            query: ['countries' => $countries]
        );

        return GetTravelProgramsResponse::fromArray(data: $response->json());
    }

    /**
     * @param string $key
     * @return GetPolicyResponse
     */
    public function getPolicy(string $key): GetPolicyResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/policy",
            query: ['key' => $key]
        );

        return new GetPolicyResponse($response);
    }

    /**
     * @param int|null $travelTypeId
     * @return GetTravelMultiDayTypesResponse
     */
    public function getTravelMultiDayTypes(?int $travelTypeId = null): GetTravelMultiDayTypesResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/multi-day-types",
            query: ['travelTypeId' => $travelTypeId]
        );

        return GetTravelMultiDayTypesResponse::fromArray(data: $response->json());
    }

    /**
     * @param int|null $activityTypeId
     * @return GetTravelGroupsResponse
     */
    public function getTravelGroups(?int $activityTypeId = null): GetTravelGroupsResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/groups",
            query: ['activityTypeId' => $activityTypeId]
        );

        return GetTravelGroupsResponse::fromArray(data: $response->json());
    }

    /**
     * @param int $contract_id
     * @return GetPolicyLinkResponse
     */
    public function getPolicyLink(int $contract_id): GetPolicyLinkResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/get-policy-link",
            query: ['contract_id' => $contract_id]
        );

        return GetPolicyLinkResponse::fromArray(data: $response->json());
    }

    /**
     * @return GetTravelCountriesResponse
     */
    public function getTravelCountries(): GetTravelCountriesResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/countries"
        );

        return GetTravelCountriesResponse::fromArray(data: $response->json());
    }

    /**
     * @return GetTravelActivitiesResponse
     */
    public function getTravelActivities(): GetTravelActivitiesResponse
    {
        $response = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.travel.baseUrl')
                ),
            url: "/travel/activities"
        );

        return GetTravelActivitiesResponse::fromArray(data: $response->json());
    }
}
