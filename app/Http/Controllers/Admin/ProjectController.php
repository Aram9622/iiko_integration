<?php

namespace App\Http\Controllers\Admin;

use App\Models\IntegrationProvider;
use App\Services\Media\Conversions\CoverConversion;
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
    protected ImageRepository $logoRepository;

    protected ImageRepository $coverRepository;

    public function __construct(ImageRepository $imageRepository)
    {
        $this->logoRepository = $imageRepository->disk('project_logos');

        $this->coverRepository = $imageRepository->disk('project_covers');
    }

    public function show(Project $project)
    {
        $project->load([
            'settings',
            'currentTariff',
            'currentTariffRequest',
            'lastTariff',
            'activeShift',
        ]);

        return $this->baseJson(data: new ProjectResource($project));
    }

    public function destroy(Project $project)
    {
        DB::transaction(function () use($project) {
            // TODO: добавлять изображения в таблицу БД (после чего поменять местами)
            $project->delete();
            $this->logoRepository->deleteImage($project->logo);
            $this->coverRepository->deleteImage($project->cover);
        });

        return $this->baseJson(message: ResponseHelper::success(__('projects.messages.deleted')));
    }

    public function update(ProjectUpdateRequest $request, Project $project)
    {
        $fields = $request->validated();

        $isLogo = !empty($fields['logo']);
        $isNullableLogo = isset($fields['logo']) && !$isLogo;
        $isDeleteLogo = $project->logo && ($isNullableLogo || $isLogo);

        $isCover = !empty($fields['cover']);
        $isNullableCover = isset($fields['cover']) && !$isCover;
        $isDeleteCover = $project->logo && ($isNullableCover || $isCover);

        if ($isLogo) {
            $fields['logo'] = $this->logoRepository->saveImage($fields['logo']);
        }

        if ($isDeleteLogo) {
            $this->logoRepository->deleteImage($project->logo);
        }

        if ($isCover) {
            $fields['cover'] = $this->coverRepository->saveImage($fields['cover'], new CoverConversion);
        }

        if ($isDeleteCover) {
            $this->coverRepository->deleteImage($project->cover);
        }

        $project->fill($fields);
        $project->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('projects.messages.updated')));
    }

    public function create(ProjectCreateRequest $request)
    {
        $fields = [...$request->validated(), ...$request->only(['user_id'])];

        if (!empty($fields['logo'])) {
            $fields['logo'] = $this->logoRepository->saveImage($fields['logo']);
        }

        if (!empty($fields['cover'])) {
            $fields['cover'] = $this->coverRepository->saveImage($fields['cover'], new CoverConversion);
        }

        $project = new Project($fields);

        $project->fill($fields);
        $project->saveOrFail();

        if ($request->has('integration_iiko_uuid')) {
            $integration = IntegrationProvider::query()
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
        $projects = Project::query()
            ->with([
                'settings',
                'currentTariff',
                'currentTariffRequest',
                'lastTariff',
                'activeShift',
            ])
            ->ByUserId(request()->user()->id)
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return ProjectResource::collection($projects);
    }

    public function updateSettings(ProjectSettingsRequest $request, Project $project)
    {
        $project->settings->fill($request->validated());

        if ($request->has('signature')) {
            $project->settings->signature = encrypt($request->get('signature'));
        }

        if ($request->has('online_order') && !$request->boolean('online_order') && $project->settings->online_payment) {
            $project->settings->online_payment = false;
        }

        // TODO закрыть смену если отключается онлайн прием заказов (online_order = false)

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
