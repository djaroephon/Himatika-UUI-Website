<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('program_reviews');
        Schema::dropIfExists('programs');

        // Tabel Utama Program Kerja
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('division'); // Riset, Humas, Agama, Media, Minat Bakat, DPH
            $table->text('description');
            $table->date('target_date')->nullable();
            $table->decimal('budget', 15, 2)->default(0);
            $table->string('proposal_file')->nullable(); // Disimpan di storage privat
            $table->enum('status', [
                'draft',
                'diajukan',
                'revisi_sekretaris',
                'disetujui_sekretaris',
                'revisi_kahim',
                'disetujui',
                'dipublikasi'
            ])->default('draft');
            $table->foreignId('submitted_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // Tabel Audit Trail / Histori Catatan Review Proker
        Schema::create('program_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            $table->enum('stage', ['sekretaris', 'kahim']);
            $table->enum('decision', ['approve', 'revise']);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_reviews');
        Schema::dropIfExists('programs');
    }
};