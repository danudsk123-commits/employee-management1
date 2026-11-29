<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('employees',function(Blueprint $table){
  $table->id(); $table->string('name',120); $table->string('email',190)->unique(); $table->string('phone',30)->unique();
  $table->enum('designation',['Intern','Associate','Senior','Manager']); $table->decimal('monthly_salary',12,2);
  $table->decimal('monthly_tax',12,2)->default(0); $table->decimal('yearly_bonus',12,2)->default(0); $table->decimal('monthly_net_salary',12,2)->default(0);
  $table->timestamps(); $table->index('phone');
 }); }
 public function down(): void { Schema::dropIfExists('employees'); }
};
