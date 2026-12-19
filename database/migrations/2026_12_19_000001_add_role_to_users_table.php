<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('customer');          // customer | courier | admin
            $t->string('phone')->nullable();
            $t->string('vehicle_type')->default('bensin');    // bensin | listrik (dipilih sekali, R4)
            $t->unsignedInteger('kwh_rate')->default(2500);   // tarif per kWh, diisi sekali (R2)
            $t->unsignedTinyInteger('reminder_hour')->default(20); // jam pengingat malam (R3)
        });
    }
    public function down(): void {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'phone', 'vehicle_type', 'kwh_rate', 'reminder_hour']));
    }
};
