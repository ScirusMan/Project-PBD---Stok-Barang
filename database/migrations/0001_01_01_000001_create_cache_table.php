<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Migration cache bawaan Laravel tidak digunakan.
     * Aplikasi menggunakan file cache.
     */
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
