<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', function(Blueprint $table){ $table->boolean('is_active')->default(true)->after('usertype'); });
  Schema::table('doctors', function(Blueprint $table){ $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete(); $table->string('email')->nullable()->unique(); $table->enum('approval_status',['pending','approved'])->default('approved'); $table->boolean('is_active')->default(true); });
  Schema::table('appointments', function(Blueprint $table){ $table->longText('consultation_notes')->nullable(); $table->timestamp('completed_at')->nullable(); });
 }
 public function down(): void {
  Schema::table('appointments', function(Blueprint $table){ $table->dropColumn(['consultation_notes','completed_at']); });
  Schema::table('doctors', function(Blueprint $table){ $table->dropForeign(['user_id']); $table->dropUnique(['user_id']); $table->dropUnique(['email']); $table->dropColumn(['user_id','email','approval_status','is_active']); });
  Schema::table('users', function(Blueprint $table){ $table->dropColumn('is_active'); });
 }
};
