<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // タスクID
            $table->foreignId('customer_id')->constrained()->onDelete('cascade'); // 顧客ID (cascade: 顧客が削除されたらタスクも削除)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // 担当者ID
            $table->string('title'); // タスク内容 (例: 「初回架電」)
            $table->text('notes')->nullable(); // メモ
            $table->timestamp('due_date')->nullable(); // 期限
            $table->string('status')->default('未着手'); // ステータス (未着手, 対応中, 完了)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};