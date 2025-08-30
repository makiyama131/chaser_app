<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); // 顧客ID (自動採番)
            $table->string('name', 100); // 氏名
            $table->string('email')->nullable()->unique(); // メールアドレス (NULLを許可, 重複不可)
            $table->string('phone_number', 20)->nullable(); // 電話番号
            
            // 顧客温度感（確度）
            $table->string('accuracy', 50)->nullable()->comment('A: 今すぐ, B: 検討中, C: 情報収集');
            
            // 賃貸仲介特化項目
            $table->text('family_structure')->nullable(); // 家族構成
            $table->text('reason_for_moving')->nullable(); // 転居理由
            $table->text('current_residence_info')->nullable(); // 現在の住居情報
            $table->text('workplace')->nullable(); // 勤務先
            
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // 担当者ID (usersテーブルへの外部キー)
            $table->timestamp('last_contact_date')->nullable(); // 最終接触日
            $table->timestamps(); // created_at と updated_at (登録日時と更新日時)
            $table->softDeletes(); // deleted_at (論理削除用)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};