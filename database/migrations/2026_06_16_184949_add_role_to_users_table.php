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
    Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
        // Varsayılan olarak herkes 'user' (müşteri) olacak, admini manuel veya seeder ile belirleyeceğiz
        $table->string('role')->default('user')->after('email');
    });
}

public function down(): void
{
    Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->dropColumn('role');
    });
}
};
