<?php

namespace App\Observers;

use App\Models\Customer;
use Illuminate\Support\Facades\Auth;


class CustomerObserver
{
    /**
     * Handle the Customer "created" event.
     */
    public function created(Customer $customer): void
    {
        // A new customer was created, so let's create a follow-up task.
        $customer->tasks()->create([
            'title' => '【自動】初回架電タスク',
            'due_date' => now()->addDay(), // Set the due date for tomorrow
            'user_id' => $customer->user_id ?? Auth::id(), // Assign to the customer's agent or the creator
        ]);
    }


    /**
     * Handle the Customer "updated" event.
     */
    public function updated(Customer $customer): void
    {
        //
    }

    /**
     * Handle the Customer "deleted" event.
     */
    public function deleted(Customer $customer): void
    {
        //
    }

    /**
     * Handle the Customer "restored" event.
     */
    public function restored(Customer $customer): void
    {
        //
    }

    /**
     * Handle the Customer "force deleted" event.
     */
    public function forceDeleted(Customer $customer): void
    {
        //
    }
}
