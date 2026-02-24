<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    // Получить все задачи текущего пользователя
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $tasks = Cache::remember('user.' . $user->id . '.tasks', 1800, function() use ($user) {
            return $user->tasks()->orderBy('created_at', 'desc')->get();
        });
        
        return response()->json($tasks);
    }

    // Создать новую задачу
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'string', Rule::in(['pending', 'in_progress', 'completed'])],
        ]);

        $task = $user->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'pending',
        ]);

        Cache::forget('user.' . $user->id . '.tasks');

        return response()->json($task, JsonResponse::HTTP_CREATED);
    }

    // Получить конкретную задачу
    public function show(Request $request, Tasks $task): JsonResponse
    {
        $user = $request->user();
        
        if ($user->id !== $task->user_id) {
            return response()->json(['message' => 'Доступ запрещен'], JsonResponse::HTTP_FORBIDDEN);
        }

        return response()->json($task);
    }

    // Обновить задачу
    public function update(Request $request, Tasks $task): JsonResponse
    {
        $user = $request->user();
        
        if ($user->id !== $task->user_id) {
            return response()->json(['message' => 'Доступ запрещен'], JsonResponse::HTTP_FORBIDDEN);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', Rule::in(['pending', 'in_progress', 'completed'])],
        ]);

        $task->update($validated);
        Cache::forget('user.' . $user->id . '.tasks');

        return response()->json($task);
    }

    // Удалить задачу
    public function destroy(Request $request, Tasks $task): JsonResponse
    {
        $user = $request->user();
        
        if ($user->id !== $task->user_id) {
            return response()->json(['message' => 'Доступ запрещен'], JsonResponse::HTTP_FORBIDDEN);
        }

        $task->delete();
        Cache::forget('user.' . $user->id . '.tasks');

        return response()->json(['message' => 'Задача удалена']);
    }

    // Фильтрация задач по статусу
    public function filterByStatus(Request $request, string $status): JsonResponse
    {
        $user = $request->user();
        
        $validStatuses = ['pending', 'in_progress', 'completed'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json(['message' => 'Неверный статус'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $tasks = $user->tasks()
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($tasks);
    }
}