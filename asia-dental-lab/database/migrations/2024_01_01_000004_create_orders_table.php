<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('clinic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->string('patient_name');
            $table->enum('product_type', ['crown', 'bridge', 'full_denture', 'partial_denture', 'veneer', 'implant', 'other']);
            $table->string('shade')->nullable();
            $table->integer('quantity')->default(1);
            $table->text('teeth_positions')->nullable();
            $table->text('special_notes')->nullable();
            $table->date('order_date');
            $table->date('deadline');
            $table->enum('priority', ['normal', 'urgent'])->default('normal');
            $table->enum('status', [
                'menunggu',
                'diproses',
                'finishing',
                'siap_dikirim',
                'sudah_dikirim',
                'sudah_diterima',
                'revision',
                'cancelled'
            ])->default('menunggu');
            $table->text('revision_notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('qr_code')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
