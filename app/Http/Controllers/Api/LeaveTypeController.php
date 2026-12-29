<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use Illuminate\Http\JsonResponse;

class LeaveTypeController extends Controller
{
    public function index(): JsonResponse
    {
        $jenisCuti = LeaveType::orderBy('id')->get(['id', 'nama', 'kuota_hari']);

        return response()->json($jenisCuti);
    }
}