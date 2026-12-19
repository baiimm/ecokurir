<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('item');
            $t->string('pickup');
            $t->string('destination');
            $t->string('option')->default('instan');          // instan | hemat
            $t->unsignedInteger('fee')->default(14000);
            $t->dateTime('pickup_slot')->nullable();          // slot jemput gabungan (opsi hemat)
            $t->unsignedTinyInteger('priority')->default(1);  // 1 Bronze, 2 Silver, 3 Gold
            $t->string('status')->default('pending');         // pending | accepted | delivered | cancelled
            $t->unsignedTinyInteger('rating')->nullable();
            $t->timestamp('delivered_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
