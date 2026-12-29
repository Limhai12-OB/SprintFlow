<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a paginated list of user accounts with optional search.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim($request->string('q')->toString());

        $users = User::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = '%'.$search.'%';

                $query->where(function (Builder $subQuery) use ($pattern): void {
                    $subQuery->where('name', 'like', $pattern)
                        ->orWhere('email', 'like', $pattern);
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new user account.
     */
    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.users.create', [
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Store a newly created user account.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validated();

        $user = new User;
        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->role = UserRole::from($validated['role']);
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User {$user->name} has been created.");
    }

    /**
     * Show the form for editing an existing user account.
     */
    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        $isLastAdmin = $user->isAdmin()
            && User::query()
                ->where('role', UserRole::Admin)
                ->whereKeyNot($user->id)
                ->doesntExist();

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
            'isLastAdmin' => $isLastAdmin,
        ]);
    }

    /**
     * Update an existing user account while protecting the last Admin.
     *
     * @throws ValidationException
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validated();
        $newRole = UserRole::from($validated['role']);

        DB::transaction(function () use ($user, $validated, $newRole): void {
            // Lock current Admin rows in deterministic ID order so concurrent
            // requests cannot bypass the last-Admin safeguard or deadlock.
            $lockedAdminIds = User::query()
                ->where('role', UserRole::Admin)
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id');

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $isDemotingLastAdmin = $lockedUser->isAdmin()
                && $newRole !== UserRole::Admin
                && ! $lockedAdminIds->contains(fn ($id): bool => (int) $id !== (int) $lockedUser->id);

            if ($isDemotingLastAdmin) {
                throw ValidationException::withMessages([
                    'role' => 'Cannot remove the Admin role from the last remaining Admin account.',
                ]);
            }

            $lockedUser->fill([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (! empty($validated['password'])) {
                $lockedUser->password = $validated['password'];
            }

            $lockedUser->role = $newRole;
            $lockedUser->save();
        }, attempts: 3);

        if ($user->is($request->user()) && $newRole !== UserRole::Admin) {
            return redirect()
                ->route('dashboard')
                ->with('success', "Your account has been updated. Your role is now {$newRole->label()}.");
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User {$validated['name']} has been updated.");
    }
}
