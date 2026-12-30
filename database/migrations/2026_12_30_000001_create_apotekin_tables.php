<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('barangs', function(Blueprint $table){$table->id();$table->string('nama');$table->string('kategori');$table->unsignedInteger('harga')->default(0);$table->unsignedInteger('stok')->default(0);$table->timestamps();});
  Schema::create('pelanggans', function(Blueprint $table){$table->id();$table->string('nama');$table->text('alamat')->nullable();$table->string('telepon',20)->nullable();$table->timestamps();});
  Schema::create('suppliers', function(Blueprint $table){$table->id();$table->string('nama');$table->text('alamat')->nullable();$table->string('telepon',20)->nullable();$table->timestamps();});
  Schema::table('users', function(Blueprint $table){$table->string('username')->nullable()->unique();$table->string('role')->default('Staff');});
 }
 public function down(): void {Schema::table('users',function(Blueprint $table){$table->dropUnique(['username']);$table->dropColumn(['username','role']);});Schema::dropIfExists('suppliers');Schema::dropIfExists('pelanggans');Schema::dropIfExists('barangs');}
};
