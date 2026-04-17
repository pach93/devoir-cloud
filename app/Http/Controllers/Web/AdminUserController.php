<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $users = User::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('firstname', 'like', "%{$term}%")
                        ->orWhere('lastname', 'like', "%{$term}%")
                        ->orWhere('login', 'like', "%{$term}%")
                        ->orWhere('classe', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('niveau'), fn ($query) => $query->where('niveau', $request->string('niveau')->toString()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'unique:users,login'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'classe' => ['nullable', 'string', 'max:255'],
            'niveau' => ['required', 'in:bachelor,master,admin'],
            'role' => ['required', 'in:student,admin'],
            'active' => ['nullable', 'boolean'],
        ]);

        $validated['active'] = $request->boolean('active', true);
        $validated['xp'] = 0;

        $user = User::query()->create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Utilisateur ajoute avec succes.',
                'user' => $user,
            ], 201);
        }

        return redirect()->route('admin.users')->with('status', 'Utilisateur ajoute avec succes.');
    }
}
