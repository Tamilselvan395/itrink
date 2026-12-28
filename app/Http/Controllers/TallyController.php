<?php

namespace App\Http\Controllers;

use App\Services\TallyConnectionService;
use Illuminate\Http\JsonResponse;

class TallyController extends Controller
{
    public function __construct(
        public TallyConnectionService $tallyService
    ) {}

    /**
     * Test connectivity and XML communication with the local TallyPrime server.
     */
    public function testConnection(): JsonResponse
    {
        $result = $this->tallyService->testConnection();

        return response()->json(
            $result,
            $result['connected'] ? 200 : 503
        );
    }
}
