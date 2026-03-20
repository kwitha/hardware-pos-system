<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CashierController extends Controller
{
    public function index()
    {
        $cashiers = User::where('role', 'cashier')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($cashiers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', Password::min(8)],
        ]);

        $cashier = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'cashier',
        ]);

        return response()->json($cashier, 201);
    }

    public function update(Request $request, User $cashier)
    {
        // Prevent editing admins through this endpoint
        if ($cashier->role !== 'cashier') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $cashier->id,
            'password' => ['nullable', Password::min(8)],
        ]);

        $cashier->update([
            'name'  => $request->name,
            'email' => $request->email,
            ...(filled($request->password)
                ? ['password' => Hash::make($request->password)]
                : []),
        ]);

        return response()->json($cashier);
    }

    public function destroy(User $cashier)
    {
        if ($cashier->role !== 'cashier') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $cashier->delete();

        return response()->json(['message' => 'Cashier deleted.']);
    }

    public function toggleStatus(User $cashier)
    {
        if ($cashier->role !== 'cashier') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        // Uses is_active column — add migration if missing
        $cashier->update(['is_active' => !$cashier->is_active]);

        return response()->json($cashier);
    }
}