<?php

namespace App\Entities;

use App\Http\Requests\DonationStoreRequest;
use App\Models\Donation;
use App\Models\Project;

/**
 * Класс предоставляет методы по работе с сущностью Donation
 */
class DonationEntity
{
    /**
     * Метод создает сущность нового пожертование и сохраняет его, сразу же пересчитывает
     * сумму пожертований в родительском Проекте благотворительности.
     * @param DonationStoreRequest $request
     * @return Donation
     */
    public static function StoreDonation(DonationStoreRequest $request): Donation
    {
        // Валидируем данные поступившие из запроса.
        $data = $request->validated();

        // Создаем новое пожертвование.
        $donate = Donation::create($data);

        // Пересчитываем сумму пожертований в родительском Проекте благотворительности.
        Project::find($donate->project_id)->increment('donation_amount', $donate->amount);

        return $donate;
    }
}
