<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIhcFieldsToHallazgosTable extends Migration
{
    public function up()
    {
        Schema::table('hallazgos', function (Blueprint $table) {
            $table->foreignId('criterio_ihc_id')
                ->nullable()
                ->after('estado_id')
                ->constrained('criterios_ihc')
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->string('impacto_accesibilidad', 120)
                ->nullable()
                ->after('criterio_ihc_id');
        });
    }

    public function down()
    {
        Schema::table('hallazgos', function (Blueprint $table) {
            if (Schema::hasColumn('hallazgos', 'criterio_ihc_id')) {
                $table->dropForeign(['criterio_ihc_id']);
                $table->dropColumn('criterio_ihc_id');
            }
            if (Schema::hasColumn('hallazgos', 'impacto_accesibilidad')) {
                $table->dropColumn('impacto_accesibilidad');
            }
        });
    }
}
