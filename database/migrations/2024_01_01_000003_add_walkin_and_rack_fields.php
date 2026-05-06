<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // STEP 1 - Buat tabel racks jika belum ada
        if (!Schema::hasTable('racks')) {
            Schema::create('racks', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('label')->nullable();
                $table->string('location')->nullable();
                $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
                $table->integer('capacity')->default(1);
                $table->unsignedBigInteger('current_order_id')->nullable();
                $table->string('color')->default('#2563EB');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // STEP 2 - Tambah kolom ke orders jika belum ada
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'is_walkin')) {
                $table->boolean('is_walkin')->default(false)->after('is_delivery');
            }
            if (!Schema::hasColumn('orders', 'walkin_name')) {
                $table->string('walkin_name')->nullable()->after('is_walkin');
            }
            if (!Schema::hasColumn('orders', 'walkin_phone')) {
                $table->string('walkin_phone')->nullable()->after('walkin_name');
            }
            if (!Schema::hasColumn('orders', 'rack_code')) {
                $table->string('rack_code')->nullable()->after('walkin_phone');
            }
            if (!Schema::hasColumn('orders', 'rack_id')) {
                $table->unsignedBigInteger('rack_id')->nullable()->after('rack_code');
            }
        });

        // STEP 3 - Tambah foreign key jika belum ada
        if (Schema::hasColumn('orders', 'rack_id')) {
            try {
                Schema::table('orders', function (Blueprint $table) {
                    $table->foreign('rack_id')
                          ->references('id')
                          ->on('racks')
                          ->nullOnDelete();
                });
            } catch (\Exception $e) {
                // Foreign key mungkin sudah ada, skip
            }
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try { $table->dropForeign(['rack_id']); } catch (\Exception $e) {}
            $cols = ['is_walkin','walkin_name','walkin_phone','rack_code','rack_id'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::dropIfExists('racks');
    }
};