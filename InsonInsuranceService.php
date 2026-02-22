<?php
declare(strict_types=1);

namespace App\Integrations\InsonInsurance;

use App\Integrations\Contracts\InsuranceIntegration;
use App\Integrations\InsonInsurance\Resources\Kasko\KaskoResource;

use App\Integrations\InsonInsurance\Resources\Osago\OsagoResource;
use App\Integrations\InsonInsurance\Resources\Provider\ProviderResource;
use App\Integrations\InsonInsurance\Resources\Travel\TravelResource;
use App\Traits\BuildBaseRequest;
use App\Traits\CanSendGetRequests;
use App\Traits\CanSendPostRequests;
use App\Traits\CanSendPutRequests;

final class InsonInsuranceService implements InsuranceIntegration
{
    use BuildBaseRequest;
    use CanSendGetRequests;
    use CanSendPostRequests;
    use CanSendPutRequests;


    public function __construct(
        private readonly string $username,
        private readonly string $password,
    ) {}

    /**
     * @return KaskoResource
     */
    public function kasko(): KaskoResource
    {
        return new KaskoResource(
            service: $this,
        );
    }

    /**
     * @return OsagoResource
     */
    public function osago(): OsagoResource
    {
        return new OsagoResource(
            service: $this,
        );
    }

    /**
     * @return TravelResource
     */
    public function travel(): TravelResource
    {
        return new TravelResource(
            service: $this,
        );
    }


    /**
     * @return ProviderResource
     */
    public function provider(): ProviderResource
    {
        return new ProviderResource(
            service: $this,
        );
    }
}
