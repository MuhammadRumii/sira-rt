<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 30)->unique()->after('name');
            $table->string('phone', 20)->nullable()->after('nik');
            // jika tidak ingin pakai email, tetap biarkan nullable
            $table->string('email')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'phone']);
            // tidak mengubah email kembali karena perubahan mungkin kompleks
        });
    }
};
