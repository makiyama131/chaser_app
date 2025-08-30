<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer; // ← Customerモデルをインポート
use Illuminate\Support\Facades\Auth; // <-- これを追加




class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // データベースから全ての顧客情報を登録日の新しい順で取得
        $customers = Customer::latest()->get();

        // 取得した顧客情報を'customers.index'ビューに渡して表示
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // バリデーション（入力値のチェック）
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255|unique:customers,email',
            'phone_number' => 'nullable|string|max:20',
        ]);

        // データベースに保存
        Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'user_id' => Auth::id(), // <-- Add this line

        ]);

        // 顧客一覧ページにリダイレクトし、成功メッセージを表示
        return redirect()->route('customers.index')->with('success', '顧客を登録しました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer) // 引数でCustomerモデルを受け取る
    {
        // 顧客情報を'customers.edit'ビューに渡す
        return view('customers.edit', compact('customer'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // バリデーション
        $request->validate([
            'name' => 'required|string|max:100',
            // 自分自身のメールアドレスはユニークチェックから除外する
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'phone_number' => 'nullable|string|max:20',
        ]);

        // データを更新
        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
        ]);

        // 顧客一覧ページにリダイレクト
        return redirect()->route('customers.index')->with('success', '顧客情報を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        // データを削除
        $customer->delete();

        // 顧客一覧ページにリダイレクト
        return redirect()->route('customers.index')->with('success', '顧客を削除しました。');
    }
    public function kanban()
    {
        // Define the order of statuses for the Kanban board
        $statusOrder = ['新規反響', '追客中', '来店予約', '来店済み', '申込対応中', '契約済み', '失注'];

        // Fetch customers and group them by status
        $customersByStatus = Customer::all()->groupBy('status')->sortBy(function ($customers, $status) use ($statusOrder) {
            return array_search($status, $statusOrder);
        });

        return view('customers.kanban', [
            'customersByStatus' => $customersByStatus,
            'statuses' => $statusOrder
        ]);
    }
}
