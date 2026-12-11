<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\VisitReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsApiController extends Controller
{
	public function __invoke(Request $request): JsonResponse
	{
		$days = (int) $request->query('days', 7);
		$days = in_array($days, [7, 30, 90], true) ? $days : 7;

		return response()->json((new VisitReport($days))->toArray());
	}
}
