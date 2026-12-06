
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_translations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('note_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('language', 10);

            $table->longText('translated_content');

            $table->timestamps();

            $table->unique(['note_id', 'language']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_translations');
    }
};
