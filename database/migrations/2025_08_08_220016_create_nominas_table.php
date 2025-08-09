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
        Schema::create('nominas', function (Blueprint $table) {
            $table->id();

            $table->string('codigo');
            $table->string('rfc');
            $table->string('empleado');
            $table->decimal('sueldo',7,2);
            $table->decimal('7mo_dia',7,2);
            $table->decimal('hora_extra',7,2);
            $table->decimal('destajos',7,2);
            $table->decimal('bono_asist',7,2);
            $table->decimal('bono_punt',7,2);
            $table->decimal('despensa',7,2);
            $table->decimal('otras_percep',7,2);
            $table->decimal('total_percep',7,2);
            $table->decimal('ret_Inv_vida',7,2);
            $table->decimal('ret_cesantia',7,2);
            $table->decimal('ret_enf_mat_obrero',7,2);
            $table->decimal('seg_viv_infonavit',7,2);
            $table->decimal('prestamo_info_fd',7,2);
            $table->decimal('prestamo_info_cf',7,2);
            $table->decimal('subs_empleo_acredit',7,2);
            $table->decimal('subs_empleo_mes',7,2);
            $table->decimal('isr_antes_subs_empleo',7,2);
            $table->decimal('isr_mes',7,2);
            $table->decimal('imss',7,2);
            $table->decimal('prestamo_fonacot',7,2);
            $table->decimal('prestamo_emp',7,2);
            $table->decimal('otros_desc',7,2);
            $table->decimal('ajuste_sub_empleo',7,2);
            $table->decimal('subs_entregado_no_corresp',7,2);
            $table->decimal('ajuste_neto',7,2);
            $table->decimal('isr_ajuste_mensual',7,2);
            $table->decimal('isr_ajustado_subsidio',7,2);
            $table->decimal('ajuste_subsidio_causado',7,2);
            $table->decimal('ptmo_empresa2',7,2);
            $table->decimal('otras_deducciones',7,2);
            $table->decimal('total_deducciones',7,2);
            $table->decimal('neto',7,2);
            $table->decimal('invalidez_vida',7,2);
            $table->decimal('cesantia_vejez',7,2);
            $table->decimal('enf_mat_patron',7,2);
            $table->decimal('2porc_fondo_retiro_sar8',7,2);
            $table->decimal('2porc_impuesto_estatal',7,2);
            $table->decimal('riesgo_trabajo9',7,2);
            $table->decimal('imss_empresa',7,2);
            $table->decimal('infonavit_empresa',7,2);
            $table->decimal('guarderia_imss7',7,2);
            $table->decimal('otras_obligaciones',7,2);
            $table->decimal('total_obligaciones',7,2);
            $table->bigInteger('created_by');
            $table->timestamp('created_at');
            $table->bigInteger('updated_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nominas');
    }
};
