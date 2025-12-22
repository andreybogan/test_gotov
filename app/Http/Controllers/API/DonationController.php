<?php

namespace App\Http\Controllers\API;

use App\Entities\DonationEntity;
use App\Http\Controllers\Controller;
use App\Http\Requests\DonationStoreRequest;
use App\Http\Resources\DonationResource;
use Illuminate\Http\JsonResponse;

class DonationController extends Controller
{
    /**
     * Метод контроллера отвечающий за добавление нового пожертвование.
     * @param DonationStoreRequest $request
     * @return JsonResponse
     */
    public function store(DonationStoreRequest $request): JsonResponse
    {
        // Добавляем новое пожертование.
        $donation = DonationEntity::StoreDonation($request);

        return response()->json([
            'data' => DonationResource::make($donation)->resolve(),
        ]);
    }
}
