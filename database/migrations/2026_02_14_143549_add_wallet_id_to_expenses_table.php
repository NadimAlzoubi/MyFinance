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
        // 1. Create a default 'Cash' wallet for any user who has expenses but no wallet
        // We can't easily use Eloquent here safely, so we use DB facade.
        $usersWithExpenses = DB::table('expenses')->distinct()->pluck('user_id');

        foreach ($usersWithExpenses as $userId) {
            $walletId = DB::table('wallets')->where('user_id', $userId)->where('name', 'Cash')->value('id');

            if (!$walletId) {
                $walletId = DB::table('wallets')->insertGetId([
                    'user_id' => $userId,
                    'name' => 'Cash',
                    'type' => 'cash',
                    'balance' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('wallet_id')->nullable()->after('user_id');
        });

        // 2. Assign existing expenses to the 'Cash' wallet of the user
        // We need to do this user by user or join.
        // A simpler way for a migration script:
        
        $expenses = DB::table('expenses')->whereNull('wallet_id')->get();
        foreach($expenses as $expense) {
             $walletId = DB::table('wallets')
                ->where('user_id', $expense->user_id)
                ->where('name', 'Cash')
                ->value('id');
            
            if ($walletId) {
                DB::table('expenses')
                    ->where('id', $expense->id)
                    ->update(['wallet_id' => $walletId]);
            }
        }

        // 3. Make wallet_id non-nullable and add foreign key
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('wallet_id')->nullable(false)->change();
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['wallet_id']);
            $table->dropColumn('wallet_id');
        });
    }
};
