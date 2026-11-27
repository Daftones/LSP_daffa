<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users', function(Blueprint $t){ $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password'); $t->enum('role',['admin','peserta'])->default('peserta'); $t->enum('status',['pending','accepted','rejected'])->default('pending'); $t->rememberToken(); $t->timestamps(); });
  Schema::create('sports', function(Blueprint $t){ $t->id(); $t->string('name'); $t->text('description'); $t->unsignedInteger('fee'); $t->unsignedInteger('quota'); $t->date('event_date'); $t->timestamps(); });
  Schema::create('registrations', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->constrained()->restrictOnDelete(); $t->foreignId('sport_id')->constrained()->restrictOnDelete(); $t->enum('status',['pending','accepted','rejected'])->default('pending'); $t->unsignedInteger('fee'); $t->unique(['user_id','sport_id']); $t->index(['sport_id','status']); $t->timestamps(); });
  Schema::create('payments', function(Blueprint $t){ $t->id(); $t->foreignId('registration_id')->unique()->constrained()->restrictOnDelete(); $t->unsignedInteger('amount'); $t->string('proof'); $t->enum('status',['pending','accepted','rejected'])->default('pending'); $t->timestamps(); });
  Schema::create('announcements', function(Blueprint $t){ $t->id(); $t->string('title'); $t->text('body'); $t->timestamps(); });
 }
 public function down(): void { foreach(['announcements','payments','registrations','sports','users'] as $table) Schema::dropIfExists($table); }
};
