<?php

namespace App\Pipelines\Filters;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

/**
 * Класс отвечающий за добавление условия сортировки по полю "Сумма пожертвований".
 */
class SortAmountFilter implements FilterInterface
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
        if (request()->get('sort_amount')) {
            $builder->OrderBy('donation_amount', request()->get('sort_amount'));
        }

        return $next($builder);
    }
}
