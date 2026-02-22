<?php

namespace App\Integrations\Contracts;
use App\Integrations\NeoInsurance\Resources\MiniKasko\Requests\CalculateRequest;
use App\Integrations\NeoInsurance\Resources\MiniKasko\Requests\CheckRequest;
use App\Integrations\NeoInsurance\Resources\MiniKasko\Requests\GenerateRequest;
use App\Integrations\NeoInsurance\Resources\MiniKasko\Responses\CalculateResponse;
use App\Integrations\NeoInsurance\Resources\MiniKasko\Responses\CheckResponse;
use App\Integrations\NeoInsurance\Resources\MiniKasko\Responses\GenerateResponse;

interface IntegrationMiniKaskoResource extends IntegrationResource
{
    /**
     * @return ResourceResponse|CalculateResponse
     */
    public function calculate(): ResourceResponse|CalculateResponse;


    /**
     * @param ResourceRequest|GenerateRequest $request
     * @return ResourceResponse|GenerateResponse
     */
    public function generate(ResourceRequest|GenerateRequest $request): ResourceResponse|GenerateResponse;

    /**
     * @param ResourceRequest|CheckRequest $request
     * @return ResourceResponse|CheckResponse
     */
    public function check(ResourceRequest|CheckRequest $request): ResourceResponse|CheckResponse;
}
