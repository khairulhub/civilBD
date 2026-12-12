<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->text('shipping_address')->nullable();
            }

            if (!Schema::hasColumn('orders', 'phone')) {
                $table->string('phone')->nullable();
            }

            if (!Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable();
            }

            $table->decimal('subtotal', 12, 2)->nullable()->change();
            $table->decimal('delivery_charge', 12, 2)->nullable()->change();
            $table->string('delivery_address')->nullable()->change();
            $table->string('status')->default('pending')->change();
            $table->string('payment_status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['shipping_address', 'phone', 'notes'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }

            $table->decimal('subtotal', 12, 2)->nullable(false)->change();
            $table->decimal('delivery_charge', 12, 2)->nullable(false)->change();
            $table->string('delivery_address')->nullable(false)->change();
            $table->enum('status', ['pending', 'confirmed', 'processing', 'dispatched', 'delivered', 'cancelled'])
                ->default('pending')
                ->change();
            $table->enum('payment_status', ['unpaid', 'partial', 'paid', 'refunded'])
                ->default('unpaid')
                ->change();
        });
    }
};
