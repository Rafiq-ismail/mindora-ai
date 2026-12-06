
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_question_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quiz_attempt_id')
                ->constrained('quiz_attempts')
                ->cascadeOnDelete();

            $table->text('question');
            $table->string('topic');
            $table->string('difficulty', 20);

            $table->unsignedTinyInteger('selected_answer')->nullable();
            $table->unsignedTinyInteger('correct_answer');

            $table->boolean('is_correct');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_question_results');
    }
};
