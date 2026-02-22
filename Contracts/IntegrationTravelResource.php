<?php

namespace App\Integrations\Contracts;

interface IntegrationTravelResource extends IntegrationResource
{
    /**
     * @return ResourceResponse
     */
    public function tariffs(): ResourceResponse;

    /**
     * @param ResourceRequest $request
     * @return ResourceResponse
     */
    public function calculate(ResourceRequest $request): ResourceResponse;


    /**
     * @param ResourceRequest $request
     * @return ResourceResponse
     */
    public function generate(ResourceRequest $request): ResourceResponse;


    /**
     * @param ResourceRequest $request
     * @return ResourceResponse
     */
    public function check(ResourceRequest $request): ResourceResponse;

    /**
     * @param ResourceRequest $request
     * @return ResourceResponse
     */
    public function activate(ResourceRequest $request): ResourceResponse;
}
