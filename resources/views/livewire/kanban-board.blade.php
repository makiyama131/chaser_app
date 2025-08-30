<div class="flex space-x-4 overflow-x-auto pb-4"
    x-data="{
        init() {
            document.querySelectorAll('.kanban-column').forEach(column => {
                new Sortable(column, {
                    group: 'kanban',
                    animation: 150,
                    onEnd: (evt) => {
                        let customerId = evt.item.dataset.id;
                        let newStatus = evt.to.dataset.status;
                        @this.call('onStatusUpdate', customerId, newStatus);
                    }
                });
            });
        }
    }">

    @foreach ($statuses as $status)
        <div class="bg-gray-100 rounded-lg p-3 w-80 flex-shrink-0">
            <h3 class="font-bold text-lg mb-3">{{ $status }}</h3>
            <div class="space-y-3 kanban-column" data-status="{{ $status }}">
                @foreach ($customersByStatus[$status] ?? [] as $customer)
                    <div class="bg-white p-4 rounded-md shadow-sm" data-id="{{ $customer->id }}" wire:key="customer-{{ $customer->id }}">
                        <p class="font-semibold">{{ $customer->name }}</p>
                        <p class="text-sm text-gray-600">{{ $customer->email }}</p>
                        <div class="mt-3 text-sm">
                            <a href="{{ route('customers.show', $customer->id) }}" class="text-indigo-600 hover:underline">詳細</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>