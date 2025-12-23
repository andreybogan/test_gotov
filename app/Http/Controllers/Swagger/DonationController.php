<?php

namespace App\Http\Controllers\Swagger;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 *
 * @OA\Post(
 *     path="/api/donations",
 *     summary="Создать",
 *     tags={"Donation"},
 *
 *     @OA\RequestBody(
 *         @OA\JsonContent (
 *             allOf={
 *                 @OA\Schema (
 *                     @OA\Property(property="project_id",type="integer"),
 *                     @OA\Property(property="donate_at",type="date"),
 *                     @OA\Property(property="amount",type="integer"),
 *                     @OA\Property(property="comment",type="string"),
 *                 )
 *             }
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="OK",
 *         @OA\JsonContent (
 *             @OA\Property(property="data", type="object",
 *                     @OA\Property(property="id",type="integer"),
 *                     @OA\Property(property="project_id",type="integer"),
 *                     @OA\Property(property="donate_at",type="date"),
 *                     @OA\Property(property="amount",type="integer"),
 *                     @OA\Property(property="comment",type="string"),
 *              ),
 *         )
 *     ),
 * ),
 *
 */
class DonationController extends Controller
{
    //
}
