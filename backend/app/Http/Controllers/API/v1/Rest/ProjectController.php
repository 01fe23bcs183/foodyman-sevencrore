<?php

namespace App\Http\Controllers\API\v1\Rest;

use App\Helpers\ResponseError;
use App\Services\ProjectService\ProjectService;
use Illuminate\Http\JsonResponse;

class ProjectController extends RestBaseController
{
    public function licenceCheck(): JsonResponse
    {
        // Open source - always return success
        $response = (object)[
            'local'  => true,
            'active' => true,
            'key'    => 'open-source',
        ];

        return $this->successResponse(
            trans('errors.' . ResponseError::NO_ERROR, [], $this->language),
            $response
        );
    }
}
