<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->string('reference_number', 100)->nullable()->after('number');
            $table->date('reference_date')->nullable()->after('reference_number');
            $table->string('category', 100)->nullable();
            $table->string('confidentiality', 100)->nullable();
            $table->string('urgency', 100)->nullable();
            $table->string('template', 150)->nullable();
            $table->longText('body')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('main_unit', 150)->nullable();
            $table->string('main_recipient', 150)->nullable();
            $table->string('copy_unit', 150)->nullable();
            $table->string('copy_recipient', 150)->nullable();
            $table->string('verifier', 150)->nullable();
            $table->string('signatory', 150)->nullable();
            $table->string('delivery_method', 50)->nullable();
            $table->date('schedule_date')->nullable();
            $table->time('schedule_time')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn([
                'reference_number', 'reference_date', 'category', 'confidentiality',
                'urgency', 'template', 'body', 'attachment_path', 'main_unit',
                'main_recipient', 'copy_unit', 'copy_recipient', 'verifier',
                'signatory', 'delivery_method', 'schedule_date', 'schedule_time',
            ]);
        });
    }
};
