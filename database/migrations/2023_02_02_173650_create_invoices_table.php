<?php

declare(strict_types=1);

use App\Enums\Invoices\InvoiceStatusEnum;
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
        Schema::create('invoices', static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->enum('status', InvoiceStatusEnum::values())->default(InvoiceStatusEnum::Draft->value);
            $table->string('customer_name');
            $table->string('customer_email');
            $table->float('total_price')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
