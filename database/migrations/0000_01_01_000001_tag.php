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
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable( false);
            $table->string('slug')->nullable( false);
            $table->string('topic')->nullable(true);
            $table->enum('visible', ['YES','NO'])->nullable(false)->default('NO');
            $table->unsignedInteger( 'sort_order')->nullable( true);
            $table->dateTime('expires_at')->nullable(true);
            $table->timestamps();
        });

        // add a tag at a point in the future (for example a promotion that starts at a specific date\time)
        Schema::create('tags_queue', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(false);
            $table->unsignedBigInteger('tag_id')->nullable(false);
            $table->foreign('tag_id')
                ->references('id')
                ->on('tags')
                ->onDelete(' cascade');
            $table->enum('visible', ['YES','NO'])->nullable(false)->default('NO');
            $table->dateTime('enables_at')->nullable(true);
            $table->dateTime('expires_at')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tags_queue');
        Schema::dropIfExists('tags');
    }
};
