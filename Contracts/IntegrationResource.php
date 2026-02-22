<?php

namespace App\Integrations\Contracts;

interface IntegrationResource
{

    /**
     * @param InsuranceIntegration $service
     */
    public function __construct(InsuranceIntegration $service);
}
