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
        Schema::create('translations', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->index();
            $table->foreignId('locale_id')->constrained('locales')->cascadeOnDelete();
            $table->text('value');
            $table->timestamps();

            // Composite unique to avoid duplicate key/locale rows
            $table->unique(['key', 'locale_id']);

            // For fast search on value (MySQL) consider fulltext index if available:
            // $table->fullText('value');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
