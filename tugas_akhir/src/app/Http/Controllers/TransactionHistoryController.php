<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionHistory;
use App\Models\Worker;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Class TransactionHistoryController
 *
 * Manages the history of tasks assigned to workers,
 * allowing status updates from both admin and worker perspectives.
 *
 * @package App\Http\Controllers
 */
class TransactionHistoryController extends Controller
{
    /**
     * Display a listing of the transaction histories.
     * The view is filtered based on the user's role.
     */
    public function index()
    {
        $query = TransactionHistory::query();

        if (Auth::user()->role == 'worker') {
            // Worker only sees their own tasks
            $worker = Worker::where('user_id', Auth::id())->firstOrFail();
            $query->where('worker_id', $worker->id)
                  ->with(['order.user', 'order.products']); // Eager load order and product details
        } else {
            // Admin sees all transaction histories
            $query->with(['order.user', 'worker.user']); // Eager load customer and worker details
        }

        $histories = $query->latest()->get();

        // ===================================================================
        // ======================== PERUBAHAN DI SINI ========================
        // ===================================================================
        // Mengarahkan ke path view yang benar: dashboards/tasks/index.blade.php
        return view('dashboards.tasks.index', compact('histories'));
    }

    /**
     * Display the specified transaction history.
     */
    public function show(TransactionHistory $history)
    {
        // Eager load all related data for the detail view
        $history->load(['order.user', 'order.products', 'worker.user']);
        
        // ===================================================================
        // ======================== PERUBAHAN DI SINI ========================
        // ===================================================================
        // Mengarahkan ke path view yang benar: dashboards/tasks/show.blade.php
        return view('dashboards.tasks.show', compact('history'));
    }


    /**
     * Update the status of a transaction history record.
     * Typically used by an Admin.
     */
    public function update(Request $request, TransactionHistory $history)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['ongoing', 'completed', 'canceled'])],
            'confirmation_status' => ['required', Rule::in(['pending', 'confirmed'])],
        ]);
        
        DB::beginTransaction();
        try {
            $history->update($validated);

            // Synchronize status with the related Order and Worker
            $this->synchronizeStatuses($history);
            
            DB::commit();
            return back()->with('success', 'Riwayat pekerjaan berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui riwayat: ' . $e->getMessage());
        }
    }

    /**
     * Allows a worker to mark their own task as completed.
     * This is a specific action triggered by the worker.
     */
    public function markAsCompleted(TransactionHistory $history)
    {
        // Authorization: Ensure the worker is updating their own history
        $worker = Worker::where('user_id', Auth::id())->firstOrFail();
        if ($history->worker_id !== $worker->id) {
            return back()->with('error', 'Anda tidak berwenang melakukan tindakan ini.');
        }

        DB::beginTransaction();
        try {
            $history->update([
                'status' => 'completed',
                'confirmation_status' => 'confirmed', // Worker confirmation
            ]);

            // Synchronize status with the related Order and Worker
            $this->synchronizeStatuses($history);

            DB::commit();
            return back()->with('success', 'Pekerjaan telah ditandai sebagai selesai.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyelesaikan pekerjaan: ' . $e->getMessage());
        }
    }

    /**
     * A private helper method to synchronize statuses across models.
     *
     * @param TransactionHistory $history The updated transaction history.
     */
    private function synchronizeStatuses(TransactionHistory $history)
    {
        // Update Order status based on history status
        if ($history->order) {
            if ($history->status === 'completed') {
                $history->order->update(['status' => 'completed']);
            } elseif ($history->status === 'canceled') {
                $history->order->update(['status' => 'canceled']);
            }
        }
        
        // Update Worker availability status
        if ($history->worker) {
            if (in_array($history->status, ['completed', 'canceled'])) {
                // Make worker available again if the task is finished or canceled
                $history->worker->update(['availability_status' => 'available']);
            } else if ($history->status === 'ongoing') {
                // Ensure worker is marked as working if task is ongoing
                $history->worker->update(['availability_status' => 'working']);
            }
        }
    }
}
