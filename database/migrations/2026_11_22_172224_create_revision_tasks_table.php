
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revision_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('note_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('topic');

            $table->text('description')->nullable();

            $table->enum('priority', [
                'high',
                'medium',
                'low'
            ])->default('medium');

            $table->unsignedTinyInteger('accuracy')
                ->nullable();

            $table->unsignedInteger('duration_minutes')
                ->default(30);

            $table->date('scheduled_date')->nullable();

            $table->enum('status', [
                'pending',
                'completed',
                'skipped'
            ])->default('pending');

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'scheduled_date']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_tasks');
    }
};
