<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectFilterRequest;
use App\Http\Resources\ProjectCollection;
use App\Http\Resources\ProjectShowResource;
use App\Models\Project;
use App\Pipelines\Filters\SortAmountFilter;
use App\Pipelines\Filters\SortDateFilter;
use App\Pipelines\Filters\SortOrderFilter;
use App\Pipelines\Filters\StartDateFilter;
use App\Pipelines\Filters\StatusFilter;
use App\Pipelines\ProjectPipeline;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    /**
     * Метод контроллера отвечающий за вывод списка проектов.
     * @param ProjectFilterRequest $request
     * @return ProjectCollection
     */
    public function index(ProjectFilterRequest $request): ProjectCollection
    {
        // Валидируем данные поступившие из запроса.
        $request->validated();

        // Инициализируем класс ProjectPipeline и выбираем классы фильтрации.
        $pipeline = new ProjectPipeline([
            StatusFilter::class,
            StartDateFilter::class,
            SortOrderFilter::class,
            SortDateFilter::class,
            SortAmountFilter::class,
        ]);

        // Обходим все классы фильтрации и формируем окончательный query-builder.
        // Применяем метод пагинации и подставляем количество результатов для вывода на странице.
        $projects = $pipeline->apply(Project::query())->paginate($request->per_page);

        return new ProjectCollection($projects);
    }

    /**
     * Метод контроллера отвечающий за вывод указанного проекта.
     * @param Project $project - объект указанного проекта.
     * @return JsonResponse
     */
    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'date' => ProjectShowResource::make($project)->resolve(),
        ]);
    }
}
