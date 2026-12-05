<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('value_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('casting_id')->constrained()->cascadeOnDelete();
            $table->decimal('value', 15, 2);
            $table->unsignedTinyInteger('demand')->default(50);
            $table->date('recorded_on');
            $table->timestamps();

            $table->unique(['casting_id', 'recorded_on']);
            $table->index('recorded_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('value_snapshots');
    }
};
