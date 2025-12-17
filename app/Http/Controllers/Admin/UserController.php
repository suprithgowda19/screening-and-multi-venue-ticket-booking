<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Venue;
use App\Models\Screen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of users
     * (Zeta DataTable – client side)
     */
    public function index()
    {
        $users = User::query()
            ->leftJoin('staff_screen_assignments as ssa', 'users.id', '=', 'ssa.user_id')
            ->leftJoin('screens', 'ssa.screen_id', '=', 'screens.id')
            ->leftJoin('venues', 'ssa.venue_id', '=', 'venues.id')
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'screens.name as screen_name',
                'venues.name as venue_name',
            ])
            ->with('roles') // eager-load roles only
            ->orderBy('users.created_at', 'desc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $venues  = Venue::orderBy('name')->get();
        $screens = Screen::orderBy('name')->get();

        return view('admin.users.create', compact('venues', 'screens'));
    }

    /**
     * Store a new user (admin / staff)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8'],
            'role'      => ['required', 'in:admin,staff'],
            'venue_id'  => ['required', 'exists:venues,id'],
            'screen_id' => ['required', 'exists:screens,id'],
        ]);

        DB::transaction(function () use ($validated) {

            // Create user
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Assign role (Spatie)
            $user->assignRole($validated['role']);

            // Enforce business rule explicitly
            $alreadyAssigned = DB::table('staff_screen_assignments')
                ->where('user_id', $user->id)
                ->exists();

            if ($alreadyAssigned) {
                throw ValidationException::withMessages([
                    'screen_id' => 'This staff member is already assigned to another screen.',
                ]);
            }

            // Assign screen
            DB::table('staff_screen_assignments')->insert([
                'user_id'    => $user->id,
                'venue_id'   => $validated['venue_id'],
                'screen_id'  => $validated['screen_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Show a single user (read-only)
     */
    public function show(User $user)
    {
        $user->load([
            'roles',
            'screen',
        ]);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show edit form
     */
    public function edit(User $user)
    {
        $venues  = Venue::orderBy('name')->get();
        $screens = Screen::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'venues', 'screens'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'role'      => ['required', 'in:admin,staff'],
            'venue_id'  => ['required', 'exists:venues,id'],
            'screen_id' => ['required', 'exists:screens,id'],
        ]);

        DB::transaction(function () use ($validated, $user) {

            // Update basic info
            $user->update([
                'name' => $validated['name'],
            ]);

            // Sync role (single-role model)
            $user->syncRoles([$validated['role']]);

            // Remove old assignment
            DB::table('staff_screen_assignments')
                ->where('user_id', $user->id)
                ->delete();

            // Assign new screen
            DB::table('staff_screen_assignments')->insert([
                'user_id'    => $user->id,
                'venue_id'   => $validated['venue_id'],
                'screen_id'  => $validated['screen_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // TODO (recommended later):
        // - Prevent deleting self
        // - Prevent deleting last admin

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
