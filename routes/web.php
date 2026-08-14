<?php

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

function firstAllowedDashboardRoute(?User $user): ?string
{
    $dashboardMenuRoutes = [
        'dashboard' => '/dashboard',
        'properties' => '/dashboard/properties',
        'tenants' => '/dashboard/tenants',
        'payments' => '/dashboard/payments',
        'maintenance' => '/dashboard/maintenance',
        'reports' => '/dashboard/reports',
        'roles' => '/dashboard/roles',
        'users' => '/dashboard/users',
        'settings' => '/dashboard/settings',
    ];

    if (! $user || ! $user->role || empty($user->role->menu_access)) {
        return null;
    }

    foreach (array_keys($dashboardMenuRoutes) as $menu) {
        if (in_array($menu, $user->role->menu_access, true)) {
            return $dashboardMenuRoutes[$menu];
        }
    }

    return null;
}

// Welcome/Home Page
Route::get('/', function () {
    return view('welcome');
});

// Login Routes
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $landingRoute = firstAllowedDashboardRoute(Auth::user());

        return redirect()->intended($landingRoute ?? '/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

Route::post('/dashboard', function () {
    return redirect('/dashboard');
})->middleware('auth');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'string', 'min:4'],
        'role' => ['required', 'string'],
    ]);

    $role = Role::firstOrCreate(
        ['name' => ucfirst($request->role)],
        [
            'menu_access' => ['dashboard', 'properties', 'tenants', 'payments', 'reports', 'settings'],
        ]
    );

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role_id' => $role->id,
    ]);

    return redirect('/login')->with('status', 'Account created. Please log in.');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', function () {
        if (! Auth::user()->hasMenuAccess('dashboard')) {
            $landingRoute = firstAllowedDashboardRoute(Auth::user());

            if ($landingRoute) {
                return redirect()->to($landingRoute);
            }

            abort(403, 'Access denied.');
        }

        return view('dashboard.index');
    })->name('dashboard');

    Route::get('/properties', function () {
        if (! Auth::user()->hasMenuAccess('properties')) {
            abort(403, 'Access denied.');
        }

        return view('dashboard.properties');
    })->name('properties');

    Route::get('/tenants', function () {
        if (! Auth::user()->hasMenuAccess('tenants')) {
            abort(403, 'Access denied.');
        }

        return view('dashboard.tenants');
    })->name('tenants');

    Route::get('/payments', function () {
        if (! Auth::user()->hasMenuAccess('payments')) {
            abort(403, 'Access denied.');
        }

        return view('dashboard.payments');
    })->name('payments');

    Route::get('/maintenance', function () {
        if (! Auth::user()->hasMenuAccess('maintenance')) {
            abort(403, 'Access denied.');
        }

        return view('dashboard.maintenance');
    })->name('maintenance');

    Route::get('/reports', function () {
        if (! Auth::user()->hasMenuAccess('reports')) {
            abort(403, 'Access denied.');
        }

        return view('dashboard.reports');
    })->name('reports');

    Route::get('/roles', function () {
        if (! Auth::user()->hasMenuAccess('roles')) {
            abort(403, 'Access denied.');
        }

        $roles = Role::orderBy('name')->get();

        return view('dashboard.roles', compact('roles'));
    })->name('roles');

    Route::post('/roles', function (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'menus' => ['nullable', 'array'],
        ]);

        $role = $request->filled('role_id')
            ? Role::findOrFail($request->role_id)
            : new Role();

        $role->name = $request->name;
        $role->menu_access = $request->input('menus', []);
        $role->save();

        return redirect()->route('roles')->with('success', 'Role saved successfully.');
    })->name('roles.store');

    Route::post('/roles/{id}/delete', function (int $id) {
        Role::destroy($id);

        return redirect()->route('roles')->with('success', 'Role deleted successfully.');
    })->name('roles.delete');

    Route::get('/users', function () {
        if (! Auth::user()->hasMenuAccess('users')) {
            abort(403, 'Access denied.');
        }

        $users = User::with('role')->orderBy('name')->get();

        return view('dashboard.users', compact('users'));
    })->name('users');

    Route::post('/users', function (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:4'],
            'role' => ['required', 'string', 'max:255'],
        ]);

        $role = Role::firstOrCreate(
            ['name' => ucfirst($request->role)],
            ['menu_access' => ['dashboard', 'properties', 'tenants', 'payments', 'reports', 'settings']]
        );

        $user = $request->filled('user_id')
            ? User::findOrFail($request->user_id)
            : new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $role->id;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users')->with('success', 'User saved successfully.');
    })->name('users.store');

    Route::post('/users/{id}/delete', function (int $id) {
        User::destroy($id);

        return redirect()->route('users')->with('success', 'User deleted successfully.');
    })->name('users.delete');

    Route::get('/settings', function () {
        if (! Auth::user()->hasMenuAccess('settings')) {
            abort(403, 'Access denied.');
        }

        return view('dashboard.settings');
    })->name('settings');
});
