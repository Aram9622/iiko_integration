<?php

namespace App\Http\Controllers\Admin;

use App\Models\Integration;
use App\Models\IntegrationIiko;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BaseController;
use App\Http\Resources\ProjectResource;
use App\Http\Requests\Project\ProjectCreateRequest;
use App\Http\Requests\Project\ProjectUpdateRequest;
use App\Http\Requests\Project\ProjectSettingsRequest;
use App\Http\Requests\Project\ProjectUpgradeSubscriptionRequest;
use App\Http\Requests\Project\ProjectApplicationTariffRequest;
use App\Models\Project;
use App\Models\Tariff;
use App\Repositories\ImageRepository;
use App\Helpers\ResponseHelper;

class ProjectController extends BaseController
{
    protected $imageRepository;

    public function __construct(ImageRepository $imageRepository)
    {
        $this->imageRepository = $imageRepository;
    }

    public function show(Project $project)
    {
        $project->load(['settings', 'currentTariff', 'currentTariffRequest', 'lastTariff']);

        return $this->baseJson(data: new ProjectResource($project));
    }

    public function destroy(Project $project)
    {
        DB::transaction(function () use($project) {
            // TODO: добавлять изображения в таблицу БД (после чего поменять местами)
            $project->delete();
            $this->imageRepository->deleteImage($project->logo, config('upmenu.paths.images.projects'));
        });

        return $this->baseJson(message: ResponseHelper::success(__('projects.messages.deleted')));
    }

    public function update(ProjectUpdateRequest $request, Project $project)
    {
        $isLogo = $request->hasFile('logo');
        $isNullableLogo = $request->has('logo') && !$isLogo;
        $isDeleteLogo = $project->logo && ($isNullableLogo || $isLogo);
        $fields = $request->validated();

        if ($isLogo) {
            $fields['logo'] = $this->imageRepository->saveImage($request->logo, config('upmenu.paths.images.projects'));
        }

        if ($isDeleteLogo) {
            $this->imageRepository->deleteImage($project->logo, config('upmenu.paths.images.projects'));
        }

        $project->fill($fields);
        $project->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('projects.messages.updated')));
    }

    public function create(ProjectCreateRequest $request)
    {
        $fields = [...$request->validated(), ...$request->only(['user_id'])];

        if ($request->hasFile('logo')) {
            $fields['logo'] = $this->imageRepository->saveImage($request->logo, config('upmenu.paths.images.projects'));
        }

        $project = new Project();

        $project->fill($fields);
        $project->saveOrFail();

        if ($request->has('integration_iiko_uuid')) {
            $integration = IntegrationIiko::query()
                ->findOrFail($request->get('integration_iiko_id')); //TODO в дальнейшем переделываем и используем на несколько типов интеграций
            $project->integration()
                ->create([
                    'integrationable_type' => $integration->getMorphClass(),
                    'integrationable_id' => $integration->id,
                    'uuid' => $request->get('integration_iiko_uuid')
                ]);
        }

        return $this->baseJson(message: ResponseHelper::success(__('projects.messages.created')), status: 201);
    }

    public function getAll()
    {
        $projects = Project::ByUserId(request()->user()->id)->orderBy('id', 'desc')->paginate(request('limit', 10));

        return ProjectResource::collection($projects);
    }

    public function updateSettings(ProjectSettingsRequest $request, Project $project)
    {
        $project->settings->fill($request->validated());

        if ($request->has('signature')) {
            $project->settings->signature = encrypt($request->get('signature'));
        }

        $project->settings->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('projects.messages.updated')));
    }

    public function upgradeSubscription(ProjectUpgradeSubscriptionRequest $request, Project $project, Tariff $tariff) {
        DB::transaction(function () use($project, $tariff) {
            $project->tariffs()->create([
                'tariff_id' => $tariff->id,
                'price' => $tariff->price,
                'percent' => $tariff->percent,
                'active' => $tariff->isDynamicTariff(),
                'valid_from' => today(),
                'valid_till' => today()->endOfYear(),
                # 'valid_till' => $tariff->isDynamicTariff() ? today()->addYear()->endOfDay() : today()->addDays(30)->endOfDay(),
            ]);
    
            # если мы переходим на динамический тариф, деактивируем фиксированный
            # после реализации оплаты фиксированного тарифа, сделать только при переходе на динамический тариф
            $project->deactivateCurrentSubscription();

            if ($tariff->isDynamicTariff()) {
                # переводим заявку в конечный положительный статус
                $project->currentTariffRequest->complete();
            }
        });

        return $this->baseJson(message: ResponseHelper::success('Вы успешно перешли на другой тариф'));
    }

    public function tariffRequest(ProjectApplicationTariffRequest $request, Project $project, Tariff $tariff) {
        $project->tariffRequests()->create([
            'tariff_id' => $tariff->id,
        ]);

        # отправить сообщение себе на почту и/или в telegram

        return $this->baseJson(message: ResponseHelper::success('Ваша заявка успешно зарегистрирована'));
    }
}
