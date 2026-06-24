<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
{
    Schema::create('roles', function (Blueprint $table) {
        $table->id('role_id');
        $table->string('name', 50)->unique();
        $table->timestamp('created_at')->useCurrent();
    });                          

    DB::table('roles')->insert([  
        ['name' => 'Admin'],
        ['name' => 'Manager'],
        ['name' => 'Staff'],
    ]);
}

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};