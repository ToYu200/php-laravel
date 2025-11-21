<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Показывает форму регистрации
     */
    public function create()
    {
        return view('auth.signin');
    }

    /**
     * Обрабатывает регистрацию — валидация и возврат JSON
     */
    public function registration(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // Для учебных целей: возвращаем валидированные данные в JSON
        return response()->json([
            'success' => true,
            'data' => $validated,
        ], 200);
    }
}
