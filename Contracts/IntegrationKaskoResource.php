<?php

namespace App\Integrations\Contracts;

use App\Integrations\NeoInsurance\Resources\Kasko\Requests\ActivateRequest;
use App\Integrations\NeoInsurance\Resources\Kasko\Requests\CalculateRequest;
use App\Integrations\NeoInsurance\Resources\Kasko\Requests\CheckRequest;
use App\Integrations\NeoInsurance\Resources\Kasko\Requests\GenerateRequest;
use App\Integrations\NeoInsurance\Resources\Kasko\Requests\UploadRequest;
use App\Integrations\NeoInsurance\Resources\Kasko\Requests\VehicleRequest;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\ActivateResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\CalculateResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\CheckResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\GenerateResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\TariffsResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\UploadResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\VehicleResponse;
use App\Integrations\NeoInsurance\Resources\Kasko\Responses\VehiclesResponse;

interface IntegrationKaskoResource extends IntegrationResource
{
    /**
     * @return ResourceResponse|VehiclesResponse
     */
    public function vehicles(): ResourceResponse|VehiclesResponse;

    /**
     * @return ResourceResponse|TariffsResponse
     */
    public function tariffs(): ResourceResponse|TariffsResponse;

    /**
     * @param ResourceRequest|VehicleRequest $request
     * @return ResourceResponse|VehicleResponse
     */
    public function vehicle(ResourceRequest|VehicleRequest $request): ResourceResponse|VehicleResponse;

    /**
     * @param ResourceRequest|CalculateRequest $request
     * @return ResourceResponse|CalculateResponse
     */
    public function calculate(ResourceRequest|CalculateRequest $request): ResourceResponse|CalculateResponse;


    /**
     * @param ResourceRequest|GenerateRequest $request
     * @return ResourceResponse|GenerateResponse
     */
    public function generate(ResourceRequest|GenerateRequest $request): ResourceResponse|GenerateResponse;

    /**
     * @param ResourceRequest|UploadRequest $request
     * @return ResourceResponse|UploadResponse
     */
    public function upload(ResourceRequest|UploadRequest $request): ResourceResponse|UploadResponse;

    /**
     * @param ResourceRequest|CheckRequest $request
     * @return ResourceResponse|CheckResponse
     */
    public function check(ResourceRequest|CheckRequest $request): ResourceResponse|CheckResponse;

    /**
     * @param ResourceRequest|ActivateRequest $request
     * @return ResourceResponse|ActivateResponse
     */
    public function activate(ResourceRequest|ActivateRequest $request): ResourceResponse|ActivateResponse;
}
