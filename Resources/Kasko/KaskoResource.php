<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Kasko;

use App\Integrations\Contracts\InsuranceIntegration;
use App\Integrations\Contracts\IntegrationKaskoResource;
use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\InsonInsuranceService;
use App\Integrations\InsonInsurance\Resources\Kasko\Requests\ActivateRequest;
use App\Integrations\InsonInsurance\Resources\Kasko\Requests\CalculateRequest;
use App\Integrations\InsonInsurance\Resources\Kasko\Requests\CheckRequest;
use App\Integrations\InsonInsurance\Resources\Kasko\Requests\GenerateRequest;
use App\Integrations\InsonInsurance\Resources\Kasko\Requests\PaymentRequest;
use App\Integrations\InsonInsurance\Resources\Kasko\Responses\ActivateResponse;
use App\Integrations\InsonInsurance\Resources\Kasko\Responses\CalculateResponse;
use App\Integrations\InsonInsurance\Resources\Kasko\Responses\CheckResponse;
use App\Integrations\InsonInsurance\Resources\Kasko\Responses\GenerateResponse;
use App\Integrations\InsonInsurance\Resources\Kasko\Responses\PaymentResponse;
use App\Integrations\InsonInsurance\Resources\Kasko\Responses\VehiclesResponse;


class KaskoResource implements IntegrationKaskoResource
{
    /**
     * @param InsonInsuranceService|InsuranceIntegration $service
     */
    public function __construct(
        private readonly InsonInsuranceService|InsuranceIntegration $service,
    ){}


    /**
     * @param ResourceRequest|CalculateRequest $request
     * @return CalculateResponse
     */
    public function calculate(ResourceRequest|CalculateRequest $request): CalculateResponse
    {
        return new CalculateResponse(
            response: $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.kasko.baseUrl')
                ),
                url: "/kasko/calculator",
                payload: $request->validated()->toArray()
            )
        );
    }


    /**
     * @param ResourceRequest|GenerateRequest $request
     * @return GenerateResponse
     */
    public function generate(ResourceRequest|GenerateRequest $request): GenerateResponse
    {
        return new GenerateResponse(
            response: $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.kasko.baseUrl')
                ),
                url: "/kasko/create",
                payload: $request->validated()->toArray()
            )
        );
    }

    /**
     * @param ResourceRequest|CheckRequest $request
     * @return CheckResponse
     */
    public function check(ResourceRequest|CheckRequest $request): CheckResponse
    {
        return new CheckResponse(
            response: $this->service->get(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.kasko.baseUrl')
                ),
                url: "/kasko/contract-info?" . http_build_query($request->toArray()),
            )
        );
    }

    /**
     * @param ResourceRequest $request
     * @return ActivateResponse
     */
    public function activate(ResourceRequest|ActivateRequest $request): ActivateResponse
    {
        return new ActivateResponse(
            response: $this->service->post(
                request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(
                    config('services.inson.kasko.baseUrl')
                ),
                url: "/kasko/payment/policy",
                payload: $request->toArray()
            )
        );
    }

    /**
     * @return PaymentResponse
     */
    public function payment(): PaymentResponse
    {
        // TODO: Implement payment() method.
//        return new PaymentResponse(
//            response: $this->service->get(
//                request: $this->service->buildRequestWithBasicAuth()
//                    ->baseUrl(
//                        config('services.inson.kasko.paymentsBaseUrl')
//                    ),
//                url: "/v2/payments/merchant-info",
//            )
//        );
    }

    /**
     * @return ResourceResponse
     */
    public function tariffs(): ResourceResponse
    {
        // TODO: Implement tariffs() method.
    }

    public function vehicles(): ResourceResponse
    {
        $brands = $this->service->get(
            request: $this->service->buildRequestWithBasicAuth()
                ->baseUrl(config('services.inson.kasko.baseUrl')),
            url: "/kasko/marka",
        );

        $result = [];


        foreach (($brands->object()?->markas ?? []) as $brand) {

            $models = $this->service->get(
                request: $this->service->buildRequestWithBasicAuth()
                    ->baseUrl(config('services.inson.kasko.baseUrl')),
                url: "/kasko/model?marka_id={$brand->marka_id}",
            );

            // Будем собирать модели как map, чтобы не было дублей
            $carModelsMap = [];

            foreach (($models->object()?->models ?? []) as $model) {
                $modelComplName = trim((string) ($model->model_name ?? ''));

//                // "Модель Конфигурация..." -> ["Модель", "Конфигурация..."]
//                [$baseModelName, $configName] = array_pad(explode(' ', $modelComplName, 2), 2, '');
//
//                $baseModelName = trim($baseModelName);
//                $configName    = trim($configName);

                // Ключ для группировки одинаковых моделей
                $key = mb_strtolower($modelComplName);

                // Если это первая встреча модели — создаём
                if (!isset($carModelsMap[$key])) {
                    $carModelsMap[$key] = [
                        'name' => $modelComplName,
                        // если нет отдельного id модели, оставляем первый попавшийся model_id
                        'id' => $model->model_id,
                        'car_positions' => [],
                    ];
                }

                // Добавляем комплектацию/конфигурацию в car_positions
                $carModelsMap[$key]['car_positions'][] = [
                    'name'  => $modelComplName,
                    'id'    => $model->model_id, // обычно это id конфигурации/комплектации
                    'price' => 0,
                ];
            }

            // map -> обычный массив
            $car_models = array_values($carModelsMap);

            $result[] = [
                'name' => $brand->marka_name,
                'car_models' => $car_models,
            ];
        }

        return VehiclesResponse::fromArray($result);
    }

    public function vehicle(ResourceRequest $request): ResourceResponse
    {
        // TODO: Implement vehicle() method.
    }

    public function upload(ResourceRequest $request): ResourceResponse
    {
        // TODO: Implement upload() method.
    }
}
