<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->bigIncrements('iduser');
            $table->string('nama', 500);
            $table->string('email', 200)->unique();
            $table->string('password', 300);
            $table->string('username', 200)->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('role', function (Blueprint $table) {
            $table->increments('idrole');
            $table->string('nama_role', 100)->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->increments('idrole_user');
            $table->unsignedBigInteger('iduser');
            $table->unsignedInteger('idrole');
            $table->tinyInteger('status')->default(1);
        });

        Schema::create('pemilik', function (Blueprint $table) {
            $table->increments('idpemilik');
            $table->string('no_wa', 45)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->unsignedBigInteger('iduser');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('jenis_hewan', function (Blueprint $table) {
            $table->increments('idjenis_hewan');
            $table->string('nama_jenis_hewan', 100)->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('ras_hewan', function (Blueprint $table) {
            $table->increments('idras_hewan');
            $table->string('nama_ras', 100)->nullable();
            $table->unsignedInteger('idjenis_hewan');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('pet', function (Blueprint $table) {
            $table->increments('idpet');
            $table->string('nama', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('warna_tanda', 45)->nullable();
            $table->string('jenis_kelamin', 1)->nullable();
            $table->unsignedInteger('idpemilik');
            $table->unsignedInteger('idras_hewan');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pet');
        Schema::dropIfExists('ras_hewan');
        Schema::dropIfExists('jenis_hewan');
        Schema::dropIfExists('pemilik');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('role');
        Schema::dropIfExists('user');
    }
};
