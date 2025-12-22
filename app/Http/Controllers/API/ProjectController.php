<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectFilterRequest;
use App\Http\Resources\ProjectShowResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProjectFilterRequest $request): \App\Http\Resources\ProjectCollection
    {
        $data = $request->validated();

        $projects = Project::paginate(3);

        return new \App\Http\Resources\ProjectCollection($projects);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'date' => ProjectShowResource::make($project)->resolve(),
        ]);
    }
}
