<?php

namespace App\Pipelines\Filters;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

/**
 * Класс отвечающий за добавление условия сортировки по полю "Порядок сортировки".
 */
class SortOrderFilter implements FilterInterface
{
    /**
     * Метод получает query-builder, добавляет условия сортировки запроса и возвращает изменный query-builder.
     *
     * @param Builder $builder - поступивший query-builder.
     * @param Closure $next - замыкание, которое представляет собой следующий этап обработки в цепочке.
     * @return Builder возвращает изменный query-builder.
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function handle(Builder $builder, Closure $next): Builder
    {
        // Если есть поле Порядок сортировки и нет Сортировки по сумме пожертований, добавляем запрос сортировки.
        if (request()->get('sort_order') && !request()->get('sort_amount')) {
            $builder->OrderBy('sort_order', request()->get('sort_order') ?? 'asc');
        }

        return $next($builder);
    }
}
