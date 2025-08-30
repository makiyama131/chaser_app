<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-lg mb-4">今日のタスク</h3>
                        <ul>
                            @forelse ($todaysTasks as $task)
                                <li class="border-b py-2">
                                    <a href="{{ route('customers.show', $task->customer_id) }}" class="text-blue-600 hover:underline">
                                        {{ $task->customer->name }}様: {{ $task->title }}
                                    </a>
                                </li>
                            @empty
                                <li>今日のタスクはありません。</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-lg mb-4">新着反響 (5件)</h3>
                        <ul>
                            @forelse ($recentCustomers as $customer)
                                <li class="border-b py-2">
                                    <a href="{{ route('customers.show', $customer->id) }}" class="text-blue-600 hover:underline">
                                        {{ $customer->name }}様 ({{ $customer->created_at->format('Y/m/d') }})
                                    </a>
                                </li>
                            @empty
                                <li>新しい反響はありません。</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-lg mb-4">ステータス別顧客数</h3>
                        <ul>
                            @forelse ($customerStatusCounts as $status => $count)
                                <li class="flex justify-between py-1">
                                    <span>{{ $status }}</span>
                                    <span class="font-bold">{{ $count }} 件</span>
                                </li>
                            @empty
                                <li>データがありません。</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>