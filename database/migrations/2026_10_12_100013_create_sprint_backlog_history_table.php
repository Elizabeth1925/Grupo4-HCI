<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSprintBacklogHistoryTable extends Migration
{
    public function up()
    {
        Schema::create('sprint_backlog_history', function (Blueprint $table) {
            $table->id();

            $table->unsignedTinyInteger('aplicativo_id');
            $table->foreign('aplicativo_id')
                ->references('id')->on('cat_aplicativos')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->longText('content');
            $table->json('json_data')->nullable();
            $table->text('synthesis')->nullable();
            $table->string('version_name')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sprint_backlog_history');
    }
}
