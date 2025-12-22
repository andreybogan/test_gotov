<?php

namespace App\Pipelines\Filters;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

/**
 * Interface FilterInterface
 */
interface FilterInterface
{
    /**
     * Метод получает query-builder, добавляет условия фильтрации и возвращает изменный query-builder.
     *
     * @param Builder $builder - поступивший query-builder.
     * @param Closure $next - замыкание, которое представляет собой следующий этап обработки в цепочке.
     * @return Builder возвращает изменный query-builder.
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function handle(Builder $builder, Closure $next);
}
