<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\InsonInsuranceService;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\CheckIfPersonIsDisabledRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\CheckIfPersonIsPensionerRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetDriverCoefficientRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetDriverSummaryRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetGtkVehicleByGNumberRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetOrganizationByINNRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetPersonByPassDOBRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetPersonByPINFLNoAddressRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetPersonByPINFLNonCitizenRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetPersonByPINFLRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetProvidedDiscountsRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\GetVehicleByTPassGNumberRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\PersonByBirthdateRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\PersonRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Requests\VehicleRequest;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\CheckIfPersonIsDisabledResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\CheckIfPersonIsPensionerResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetDriverCoefficientDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetDriverSummaryDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetGtkVehicleDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetOrganizationDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetPersonDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetProvidedDiscountsDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\GetVehicleDataResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\PersonResponse;
use App\Integrations\InsonInsurance\Resources\Provider\Responses\VehicleResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProviderResource
{
    /**
     * @param InsonInsuranceService $service
     */
    public function __construct(
        private readonly InsonInsuranceService $service,
    ) {}

    /**
     * @param ResourceRequest|VehicleRequest $request
     * @return VehicleResponse
     */
    public function vehicle(ResourceRequest|VehicleRequest $request): VehicleResponse
    {
        return new VehicleResponse(
            response: $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
                url: "/v1/provider/vehicle",
                payload: $request->validated()->toArray()
            )
        );
    }

    /**
     * @param ResourceRequest|PersonRequest $request
     * @return PersonResponse
     */
    public function person(ResourceRequest|PersonRequest $request): PersonResponse
    {
        return new PersonResponse(
            response: $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
                url: "/v1/provider/passport-pinfl",
                payload: $request->validated()->toArray()
            )
        );
    }
    /**
     * @param ResourceRequest|PersonByBirthdateRequest $request
     * @return PersonResponse
     */
    public function personByBirthdate(ResourceRequest|PersonByBirthdateRequest $request): PersonResponse
    {
        return new PersonResponse(
            response: $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
                url: "/v1/provider/passport-birth-date",
                payload: $request->validated()->toArray()
            )
        );
    }

    /**
     * @param ResourceRequest|GetVehicleByTPassGNumberRequest $request
     * @return GetVehicleDataResponse
     */
    public function vehicleByTPassGNumber(ResourceRequest|GetVehicleByTPassGNumberRequest $request): GetVehicleDataResponse
    {
        $cacheKey = sprintf(
            'inson_vehicle_%s_%s_%s',
            $request->govNumber ?? '',
            $request->techPassportSeria ?? '',
            $request->techPassportNumber ?? ''
        );

        $ttl = now()->addMinutes(60); // время кэширования — 10 минут (можешь изменить)
        $result = Cache::remember($cacheKey, $ttl, function () use ($request) {
            $response = $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                    ->baseUrl(config('services.inson.provider.baseUrl')),
                url: "/v1/provider/vehicle",
                payload: $request->toArray()
            );

            return GetVehicleDataResponse::fromArray(data: $response->json());
        });
        return $result;
    }

    /**
     * @param ResourceRequest|GetProvidedDiscountsRequest $request
     * @return GetProvidedDiscountsDataResponse
     */
    public function getProvidedDiscounts(ResourceRequest|GetProvidedDiscountsRequest $request): GetProvidedDiscountsDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/provided-discounts",
            payload: $request->toArray()
        );

        return GetProvidedDiscountsDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetPersonByPINFLRequest $request
     * @return GetPersonDataResponse
     */
    public function personByPinfl(ResourceRequest|GetPersonByPINFLRequest $request): GetPersonDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/pinfl",
            payload: $request->toArray()
        );

        return GetPersonDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetPersonByPINFLNonCitizenRequest $request
     * @return GetPersonDataResponse
     */
    public function personByPinflNonCitizen(ResourceRequest|GetPersonByPINFLNonCitizenRequest $request): GetPersonDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/pinfl-non-citizen",
            payload: $request->toArray()
        );

        return GetPersonDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetPersonByPINFLNoAddressRequest $request
     * @return GetPersonDataResponse
     */
    public function personLicenseByGovNumber(ResourceRequest $request): GetPersonDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/passenger-license",
            payload: $request->toArray()
        );

        return GetPersonDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetPersonByPINFLNoAddressRequest $request
     * @return GetPersonDataResponse
     */
    public function personByPinflNoAddress(ResourceRequest|GetPersonByPINFLNoAddressRequest $request): GetPersonDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/pinfl-no-address",
            payload: $request->toArray()
        );

        return GetPersonDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetPersonByPassDOBRequest $request
     * @return GetPersonDataResponse
     */
    public function personByPassDOB(ResourceRequest|GetPersonByPassDOBRequest $request): GetPersonDataResponse
    {
        $cacheKey = 'person_pass_dob_' . md5(json_encode($request->toArray()));

        // Попытка получить из кэша
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        // Запрос к API
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(config('services.inson.provider.baseUrl')),
            url: "/v1/provider/person/pass-dob",
            payload: $request->toArray()
        );

        $result = GetPersonDataResponse::fromArray($response->json());

        if (
            $result?->data?->pinfl
            && $result?->data?->regionId
            && $result?->data?->districtId
        ) {
            Cache::put($cacheKey, $result, now()->addMinutes(10));
        }
        return $result;
    }

    /**
     * @param ResourceRequest|CheckIfPersonIsPensionerRequest $request
     * @return CheckIfPersonIsPensionerResponse
     */
    public function checkPersonIsPensioner(ResourceRequest|CheckIfPersonIsPensionerRequest $request): CheckIfPersonIsPensionerResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/is-pensioner",
            payload: $request->toArray()
        );

        return CheckIfPersonIsPensionerResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|CheckIfPersonIsDisabledRequest $request
     * @return CheckIfPersonIsDisabledResponse
     */
    public function checkPersonIsDisabled(ResourceRequest|CheckIfPersonIsDisabledRequest $request): CheckIfPersonIsDisabledResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/person/is-disabled",
            payload: $request->toArray()
        );

        return CheckIfPersonIsDisabledResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetOrganizationByINNRequest $request
     * @return GetOrganizationDataResponse
     */
    public function organizationByINN(ResourceRequest|GetOrganizationByINNRequest $request): GetOrganizationDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/organization/inn",
            payload: $request->toArray()
        );

        return GetOrganizationDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetGtkVehicleByGNumberRequest $request
     * @return GetGtkVehicleDataResponse
     */
    public function gtkVehicleByGNumber(ResourceRequest|GetGtkVehicleByGNumberRequest $request): GetGtkVehicleDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/gtk-vehicle",
            payload: $request->toArray()
        );

        return GetGtkVehicleDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetDriverSummaryRequest $request
     * @return GetDriverSummaryDataResponse
     */
    public function getDriverSummary(ResourceRequest|GetDriverSummaryRequest $request): GetDriverSummaryDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/driver/summary",
            payload: $request->toArray()
        );

        return GetDriverSummaryDataResponse::fromArray(data: $response->json());
    }

    /**
     * @param ResourceRequest|GetDriverCoefficientRequest $request
     * @return GetDriverCoefficientDataResponse
     */
    public function getDriverCoefficient(ResourceRequest|GetDriverCoefficientRequest $request): GetDriverCoefficientDataResponse
    {
        $response = $this->service->post(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.provider.baseUrl')
                ),
            url: "/v1/provider/driver/coefficient",
            payload: $request->toArray()
        );

        return GetDriverCoefficientDataResponse::fromArray(data: $response->json());
    }
}
