<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('tracking_code')->nullable()->unique()->after('room_code');
            $table->string('buyer_name')->nullable()->after('organization');
            $table->string('buyer_contact')->nullable()->after('buyer_name');
            $table->unsignedInteger('duration_days')->default(1)->after('end_date');
            $table->unsignedBigInteger('total_price')->default(0)->after('total_voters');
            $table->enum('payment_status', ['PENDING', 'PAID'])->default('PAID')->after('total_price');
            $table->string('gateway_invoice_id')->nullable()->after('payment_status');
            $table->unsignedBigInteger('gateway_total_amount')->nullable()->after('gateway_invoice_id');
            $table->text('gateway_qris_string')->nullable()->after('gateway_total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn([
                'tracking_code',
                'buyer_name',
                'buyer_contact',
                'duration_days',
                'total_price',
                'payment_status',
                'gateway_invoice_id',
                'gateway_total_amount',
                'gateway_qris_string',
            ]);
        });
    }
};
