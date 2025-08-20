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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nome_fantasia', 50);
            $table->string('razao_social', 144);
            $table->string('codigo_fiscal', 18)->unique();
            $table->enum('tipo_codigo_fiscal', ["CPF", "CNPJ"])->default("CNPJ");
            $table->string('email_contato', 100);
            $table->enum('tipo_cliente', ["NOVO", "ANTIGO"])->default("NOVO");
            $table->enum('grupo_classificação', ["I", "II"])->default("I");
            $table->unsignedBigInteger('id_grupo');
            $table->foreign('id_grupo')->references('id')->on('grupos')->onDelete('cascade');
            $table->boolean('bloqueio_status_financ')->default(false);
            $table->boolean('status_produto_preco')->default(false);
            $table->enum('modalidade', ["PRIME", "POOL", "PD SITE", "NUCLEO", "NUCLEO ENG"])->default("PRIME");
            $table->date('ultima_renovacao')->nullable();
            $table->enum('ultima_renovacao_tipo', ["REN MANUAL", "REN AUTO"])->default("REN MANUAL");
            $table->enum('FIF_status', ["CORTESIA", "OK","PENDENTE","RENOV AUT"])->default("PENDENTE");
            $table->date('FIF_data_liberacao')->nullable();
            $table->unsignedBigInteger('funcionario_atualizou_modelo_1_id');
            $table->foreign('funcionario_atualizou_modelo_1_id')->references('id')->on('users')->onDelete('cascade');    
            $table->date('data_atualizacao_modelo_1')->nullable();
            $table->enum('tipo_servico',["MENSAGERIA","XML"]);
            $table->bigInteger('historico_empresa_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
