<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menus') && !Schema::hasColumn('menus', 'foto')) {
            Schema::table('menus', function (Blueprint $table) {
                $table->string('foto')->nullable();
            });
        }

        if (Schema::hasTable('pesanans')) {
            Schema::table('pesanans', function (Blueprint $table) {
                if (!Schema::hasColumn('pesanans', 'kunci_idempoten')) {
                    $table->string('kunci_idempoten')->nullable()->unique();
                }
                if (!Schema::hasColumn('pesanans', 'nama_pembeli')) {
                    $table->string('nama_pembeli')->default('');
                }
                if (!Schema::hasColumn('pesanans', 'catatan')) {
                    $table->text('catatan')->nullable();
                }
                if (!Schema::hasColumn('pesanans', 'total')) {
                    $table->integer('total')->default(0);
                }
                if (!Schema::hasColumn('pesanans', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->default(1);
                }
                if (!Schema::hasColumn('pesanans', 'status')) {
                    $table->string('status')->default('menunggu');
                }
            });
        }
    }

    public function down(): void
    {
        // Biarkan kolom tetap aman saat rollback
    }
};
