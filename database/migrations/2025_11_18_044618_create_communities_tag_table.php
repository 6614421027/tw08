<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('communities_tag', function (Blueprint $table) {
        $table->id();
        $table->foreignId('communities_id')->constrained('communities')->onDelete('cascade');
        $table->foreignId('tag_id')->constrained('tag')->onDelete('cascade');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communities_tag');
    }
};
