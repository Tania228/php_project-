<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    // Получить список всех пользователей (только для админа)
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if (!$user->is_admin) {
            return response()->json(['message' => 'Доступ запрещен'], JsonResponse::HTTP_FORBIDDEN);
        }

        $users = User::all();
        return response()->json($users);
    }

    // Обновить профиль текущего пользователя
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'unique:users,email,' . $user->id],
        ]);

        $user->update($validated);
        
        return response()->json($user);
    }

    // Удалить пользователя (только для админа)
    public function destroy(Request $request, User $user): JsonResponse
    {
        $admin = $request->user();
        
        if (!$admin->is_admin) {
            return response()->json(['message' => 'Доступ запрещен'], JsonResponse::HTTP_FORBIDDEN);
        }

        // Не даем админу удалить самого себя
        if ($admin->id === $user->id) {
            return response()->json(['message' => 'Нельзя удалить самого себя'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $user->delete();
        
        return response()->json(['message' => 'Пользователь удален']);
    }
}
