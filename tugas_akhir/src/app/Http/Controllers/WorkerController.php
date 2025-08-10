<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Class WorkerController
 *
 * Handles all administrative CRUD operations for workers.
 *
 * @package App\Http\Controllers
 */
class WorkerController extends Controller
{
    /**
     * Display a listing of all workers.
     */
    public function index()
    {
        $workers = Worker::with('user')->latest()->get();
        // Get users with role 'user' that are not yet workers, to be promoted
        $users = User::where('role', 'user')->whereDoesntHave('worker')->get();
        return view('dashboards.workers.index', compact('workers', 'users'));
    }

    /**
     * Show the form for creating a new worker.
     */
    public function create()
    {
        return view('dashboards.workers.create');
    }

    /**
     * Store a newly created worker in storage.
     * This method can either create a completely new user and worker,
     * or convert an existing user into a worker.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id', // For promoting an existing user
            'name' => 'required_without:user_id|string|max:255',
            'phone' => 'required_without:user_id|numeric|digits_between:10,15', // Assuming no_hp is a phone number
            'email' => 'required_without:user_id|string|email|max:255|unique:users',
            'password' => 'required_without:user_id|string|min:8',
        ]);

        DB::beginTransaction();
        try {
            $user = null;
            if ($request->filled('user_id')) {
                // Scenario 1: Promote an existing user to a worker
                $user = User::findOrFail($request->user_id);
                $user->update(['role' => 'worker']);
            } else {
                // Scenario 2: Create a new user with the 'worker' role
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => Hash::make($request->password),
                    'role' => 'worker',
                ]);
            }

            // Create the associated worker profile
            Worker::create([
                'user_id' => $user->id,
                'availability_status' => 'available',
            ]);

            DB::commit();
            return redirect()->route('dashboard.workers.index')->with('success', 'Pekerja berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambahkan pekerja: ' . $e->getMessage())->withInput();
        }
    }
    
    /**
     * Show the form for editing the specified worker.
     */
    public function edit(Worker $worker)
    {
        $worker->load('user'); // Eager load user data
        return view('dashboards.workers.edit', compact('worker'));
    }

    /**
     * Update the specified worker's information in storage.
     */
    public function update(Request $request, Worker $worker)
    {
        $userId = $worker->user_id;
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'phone' => 'required|numeric|digits_between:10,15', // Assuming no_hp is a phone number
            'availability_status' => ['required', Rule::in(['available', 'unavailable', 'working'])],
        ]);

        DB::beginTransaction();
        try {
            // Update user details
            $worker->user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);
            // Update worker status
            $worker->update([
                'availability_status' => $request->availability_status,
            ]);
            
            DB::commit();
            return redirect()->route('dashboard.workers.index')->with('success', 'Data pekerja berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui data pekerja: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified worker from storage.
     * This will also delete the associated user account.
     */
    public function destroy(Worker $worker)
    {
        DB::beginTransaction();
        try {
            // The user will be deleted due to the onDelete('cascade') constraint in the migration
            $worker->delete();
            DB::commit();
            return redirect()->route('dashboard.workers.index')->with('success', 'Pekerja berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
             return back()->with('error', 'Gagal menghapus pekerja. Mungkin pekerja masih memiliki tugas aktif.');
        }
    }
}
