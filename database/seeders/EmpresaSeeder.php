<?php

namespace Database\Seeders;

use App\Models\Grupo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empresa;

class EmpresaSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Verifica se o grupo empresarial já existe, caso contrário, cria um novo
    $grupoEmpresarial = Grupo::firstOrCreate(
      ['nome_grupo' => 'Grupo Teste1'],
    );
    $grupoEmpresarial = Grupo::firstOrCreate(
      ['nome_grupo' => 'Grupo Teste2'],
    );

    // Atribui o ID do grupo empresarial ao modelo Empresa
    Empresa::unguard(); // Desabilita a proteção de atribuição em massa temporariamente
    $empresa = Empresa::factory()->make();
    $empresa->id_grupo = $grupoEmpresarial->id;
    $empresa->save();
    Empresa::reguard(); // Reabilita a proteção de atribuição em massa

    Empresa::truncate(); // Limpa a tabela e reseta o ID
    Empresa::factory()->count(50)->create();
  }
}
