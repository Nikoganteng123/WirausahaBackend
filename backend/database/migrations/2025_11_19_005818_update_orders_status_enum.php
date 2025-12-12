<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update status enum untuk orders table
        // Karena MySQL tidak support ALTER ENUM langsung, kita perlu drop dan recreate
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'pending_verification', 'paid', 'processing', 'completed', 'rejected', 'success', 'failed') DEFAULT 'pending'");
        
        // Migrate existing data
        // success -> paid
        DB::table('orders')->where('status', 'success')->update(['status' => 'paid']);
        // failed -> rejected
        DB::table('orders')->where('status', 'failed')->update(['status' => 'rejected']);
        
        // Setelah migrate, kita bisa drop status lama jika perlu
        // Tapi untuk kompatibilitas, kita biarkan dulu
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migrate kembali
        DB::table('orders')->where('status', 'paid')->update(['status' => 'success']);
        DB::table('orders')->where('status', 'rejected')->update(['status' => 'failed']);
        
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'success', 'failed') DEFAULT 'pending'");
    }
};




