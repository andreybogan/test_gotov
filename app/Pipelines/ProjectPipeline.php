<?php

namespace App\Pipelines;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pipeline\Pipeline;

/**
 * Класс ProjectPipeline который реализует последовательное применение фильтров.
 */
class ProjectPipeline
{
    /**
     * Конструктор класса принимающий массив классов-фильтров.
     * @param array $filters
     */
    public function __construct(protected array $filters = []) { }

    /**
     * Метод обходит все классы фильтры и добавляет в query-builder новые условия.
     * @param Builder $builder - поступивший query-builder
     * @return Builder возвращает дополненный query-builder.
     */
    public function apply(Builder $builder): Builder
    {
        return app(Pipeline::class)
            ->send($builder)
            ->through($this->filters)
            ->thenReturn();
    }
}
