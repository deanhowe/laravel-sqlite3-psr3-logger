<?php

namespace DeanHowe\LaravelSqliteLogDb\Http\Controllers;

use DeanHowe\LaravelSqliteLogDb\Models\LogMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LogMessageController extends Controller
{
    /**
     * Display a paginated list of log messages.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $orderBy = $request->input('order_by', 'logged_at');
        $direction = $request->input('direction', 'desc');
        $level = $request->input('level');
        $search = $request->input('search');

        $query = LogMessage::query();

        // Filter by level if provided
        if ($level) {
            $query->where('level_name', strtoupper($level));
        }

        // Search in message if provided
        if ($search) {
            $query->where('message', 'like', "%{$search}%");
        }

        // Order results
        $query->orderBy($orderBy, $direction);

        // Paginate results
        $logMessages = $query->paginate($perPage);

        return response()->json($logMessages);
    }

    /**
     * Display the specified log message.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $logMessage = LogMessage::findOrFail($id);

        return response()->json($logMessage);
    }
}
