<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Integration\IntegrationIikoCreateRequest;
use App\Http\Requests\Integration\IntegrationIikoUpdateRequest;
use App\Http\Resources\IntegrationIikoResource;
use App\Models\IntegrationIiko;
use Illuminate\Http\JsonResponse;

class IntegrationIikoController extends BaseController
{
    /**
     * Получить все интеграции Iiko.
     *
     * @return IntegrationIikoResource[] Возвращает коллекцию ресурсов интеграций Iiko.
     */
    public function getAll()
    {
        $integrationsIiko = auth('api')->user()->integrationsIiko()->orderBy('id', 'desc')->paginate(request('limit', 10));

        return IntegrationIikoResource::collection($integrationsIiko);
    }

    /**
     * @param IntegrationIikoCreateRequest $request
     * @return JsonResponse
     */
    public function create(IntegrationIikoCreateRequest $request): JsonResponse
    {
        auth('api')->user()->integrationsIiko()->create($request->validated());

        return $this->baseJson(message: ResponseHelper::success(__('integration.messages.created')), status: 201);
    }

    /**
     * @param IntegrationIikoUpdateRequest $request
     * @param IntegrationIiko $integrationIiko
     * @return JsonResponse
     */
    public function update(IntegrationIikoUpdateRequest $request, IntegrationIiko $integrationIiko): JsonResponse
    {
        $fields = $request->validated();

        if($integrationIiko->api_key !== $request->get('api_key')) {
            $fields['token'] = null;
        }

        $integrationIiko->fill($fields);
        $integrationIiko->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('integration.messages.updated')));
    }

    /**
     * @param IntegrationIiko $integrationIiko
     * @return JsonResponse
     */
    public function show(IntegrationIiko $integrationIiko): JsonResponse
    {
        return $this->baseJson(data: new IntegrationIikoResource($integrationIiko));
    }

    /**
     * @param IntegrationIiko $integrationIiko
     * @return JsonResponse
     */
    public function destroy(IntegrationIiko $integrationIiko): JsonResponse
    {
        $integrationIiko->delete();

        return $this->baseJson(message: ResponseHelper::success(__('integration.messages.deleted')));
    }

}
