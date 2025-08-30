<?php
// app/Livewire/KanbanBoard.php
namespace App\Livewire;

use App\Models\Customer;
use Livewire\Component;

class KanbanBoard extends Component
{
    // This public method will be called from the frontend
    public function onStatusUpdate($customerId, $newStatus)
    {
        // Find the customer and update their status
        Customer::find($customerId)->update(['status' => $newStatus]);
    }

    public function render()
    {
        $statusOrder = ['新規反響', '追客中', '来店予約', '来店済み', '申込対応中', '契約済み', '失注'];

        $customersByStatus = Customer::all()->groupBy('status')->sortBy(function ($customers, $status) use ($statusOrder) {
            return array_search($status, $statusOrder);
        });

        return view('livewire.kanban-board', [
            'customersByStatus' => $customersByStatus,
            'statuses' => $statusOrder
        ]);
    }
}