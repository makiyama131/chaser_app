<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $customer->name }} 様の詳細情報
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="font-semibold text-lg mb-4">顧客情報</h3>
                    <p><strong>氏名:</strong> {{ $customer->name }}</p>
                    <p><strong>メールアドレス:</strong> {{ $customer->email }}</p>
                    <p><strong>電話番号:</strong> {{ $customer->phone_number }}</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="font-semibold text-lg mb-4">タスク管理</h3>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tasks.store', $customer->id) }}" class="mb-6">
                        @csrf
                        <div class="flex space-x-4">
                            <input type="text" name="title" placeholder="タスク内容"
                                class="flex-grow border-gray-300 rounded-md shadow-sm" required>
                            <input type="date" name="due_date" class="border-gray-300 rounded-md shadow-sm">
                            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">追加</button>
                        </div>
                    </form>

                    <ul>
                        @forelse ($customer->tasks()->latest()->get() as $task)
                            <li class="border-b py-2">
                                <p>{{ $task->title }} (期日: {{ $task->due_date ?? '未設定' }})</p>
                            </li>
                        @empty
                            <p>この顧客のタスクはありません。</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>