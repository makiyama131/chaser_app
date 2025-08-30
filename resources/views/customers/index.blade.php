<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('顧客一覧') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- 登録成功時のメッセージ表示 --}}
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- 新規登録ボタン --}}
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('customers.create') }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            新規登録
                        </a>
                    </div>

                    {{-- 顧客一覧テーブル --}}
                    <section class="text-gray-600 body-font">
                        <div class="container px-5 py-4 mx-auto">
                            <div class="lg:w-full w-full mx-auto overflow-auto">
                                <table class="table-auto w-full text-left whitespace-no-wrap">
                                    {{-- テーブルヘッダー --}}
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100 rounded-tl rounded-bl">名前</th>
                                            <th class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100">メールアドレス</th>
                                            <th class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100">電話番号</th>
                                            <th class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100 rounded-tr rounded-br">操作</th>
                                        </tr>
                                    </thead>
                                    {{-- テーブルボディ --}}
                                    <tbody>
                                        @foreach ($customers as $customer)
                                            <tr>
                                                <td class="px-4 py-3">{{ $customer->name }}</td>
                                                <td class="px-4 py-3">{{ $customer->email }}</td>
                                                <td class="px-4 py-3">{{ $customer->phone_number }}</td>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center">
                                                        {{-- 詳細ボタン --}}
                                                        <a href="{{ route('customers.show', $customer->id) }}" class="text-green-500 hover:text-green-700 mr-4">詳細</a>
                                                        {{-- 編集ボタン --}}
                                                        <a href="{{ route('customers.edit', $customer->id) }}" class="text-blue-500 hover:text-blue-700 mr-4">編集</a>
                                                        {{-- 削除ボタン --}}
                                                        <form method="POST" action="{{ route('customers.destroy', $customer->id) }}" onsubmit="return confirm('本当に削除しますか？');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                                削除
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>