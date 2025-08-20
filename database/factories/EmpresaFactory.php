<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmpresaFactory extends Factory
{
    public function definition(): array
    {

        $this->faker->locale('pt_BR');
        $modalidades = ["PRIME", "POOL", "PD SITE", "NUCLEO", "NUCLEO ENG"];
        $renovacaoTipos = ["REN MANUAL", "REN AUTO"];
        $fifStatus = ["CORTESIA", "OK", "PENDENTE", "RENOV AUT"];
        $tiposServico = ["MENSAGERIA", "XML"];
        $isCnpj = $this->faker->boolean;
        $codigofiscal = $isCnpj
            ? $this->faker->unique()->numerify('##.###.###/####-##')
            : $this->faker->unique()->numerify('###.###.###-##');
        // ...existing code...
        $gruposClassificacao = ["I", "II"];
// Define tipo_codigo_fiscal baseado no tamanho do código fiscal
        $tipo_codigo_fiscal = strlen(preg_replace('/\D/', '', $codigofiscal)) === 14 ? 'CNPJ' : 'CPF';
        return [
            'nome_fantasia' => $this->faker->company,
            'razao_social' => $this->faker->company . ' LTDA',
            'codigo_fiscal' => $codigofiscal,
            'tipo_codigo_fiscal' => $tipo_codigo_fiscal,
            'email_contato' => $this->faker->unique()->companyEmail,
            'grupo_classificação' => $this->faker->randomElement($gruposClassificacao),
            'id_grupo' => $this->faker->numberBetween(1, 2),
            'bloqueio_status_financ' => $this->faker->boolean,
            'status_produto_preco' => $this->faker->boolean,
            'modalidade' => $this->faker->randomElement($modalidades),
            'ultima_renovacao' => $this->faker->date(),
            'ultima_renovacao_tipo' => $this->faker->randomElement($renovacaoTipos),
            'FIF_status' => $this->faker->randomElement($fifStatus),
            'FIF_data_liberacao' => $this->faker->date(),
            'funcionario_atualizou_modelo_1_id' => $this->faker->numberBetween(1, 2),
            'data_atualizacao_modelo_1' => $this->faker->date(),
            'tipo_servico' => $this->faker->randomElement($tiposServico),
            'historico_empresa_id' => $this->faker->numberBetween(1, 10),
        ];
    }
}
