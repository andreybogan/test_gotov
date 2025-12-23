<?php

namespace App\Http\Controllers\Swagger;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * @OA\Get(
 *     path="/api/projects",
 *     summary="Получить список",
 *     tags={"Project"},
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
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                     @OA\Property(property="name",type="string"),
 *                     @OA\Property(property="slug",type="string"),
 *                     @OA\Property(property="description",type="text"),
 *                     @OA\Property(property="status",type="string"),
 *                     @OA\Property(property="start_at",type="date"),
 *              )),
 *         ),
 *     ),
 * ),
 *
 * * @OA\Get(
 *     path="/api/projects/{project}",
 *     summary="Единичная запись",
 *     tags={"Project"},
 *
 *     @OA\Parameter (
 *          description="Slug проекта",
 *          in="path",
 *          name="project",
 *          required=true,
 *          example="this_slug",
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="OK",
 *         @OA\JsonContent (
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                     @OA\Property(property="name",type="string"),
 *                     @OA\Property(property="slug",type="string"),
 *                     @OA\Property(property="description",type="text"),
 *                     @OA\Property(property="status",type="string"),
 *                     @OA\Property(property="start_at",type="date"),
 *                     @OA\Property(property="donation_amount",type="intager"),
 *                     @OA\Property(property="sub_description",type="text"),
 *              )),
 *         ),
 *     ),
 * ),
 *
 */
class ProjectController extends Controller
{
    //
}
