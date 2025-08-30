<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get today's tasks for the logged-in user
        $todaysTasks = Task::where('user_id', $user->id)
            ->whereDate('due_date', today())
            ->where('status', '!=', '完了') // Exclude completed tasks
            ->get();

        // Get the 5 most recent new customers
        $recentCustomers = Customer::latest()->take(5)->get();

        // Get customer counts grouped by status
        $customerStatusCounts = Customer::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard', compact('todaysTasks', 'recentCustomers', 'customerStatusCounts'));
    }
}