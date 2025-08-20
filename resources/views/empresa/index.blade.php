<x-app-layout title="Empresas">

    <body>
        <section class="table-section">
            <div class="table-list">

                <table class="table">
                    <thead>
                        <tr>
                            <th>Status Produto/Preço</th>
                            <th>Grupo</th>
                            <th>Tipo de Cliente</th>
                            <th>Nome da Empresa/Unidade</th>
                            <th>CPF/CNPJ</th>
                            <th>Relacionamento</th>
                            <th>Modalidade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($empresas as $empresa)
                        <tr>

                            <td>
                                @if ($empresa->status_produto_preco )
                                <span>Ativo</span>
                                @else
                                <span>Inativo</span>
                                @endif
                            </td>

                            <td>{{ $empresa->grupo->nome_grupo }}</td>
                            <td>{{ $empresa->tipo_cliente }}</td>
                            <td>{{ $empresa->razao_social }}</td>
                            <td>{{ $empresa->codigo_fiscal }}</td>
                            <td>Verificando</td>
                            <td>{{ $empresa->modalidade }}</td>
                            <td><button>View</button></td>
                        </tr>
                        @empty
                             <td colspan="8" class="text-center">Nenhuma empresa encontrada.</td>
                        @endforelse
                    </tbody>
                </table>
                <div class="clearfix">
                    {{ $empresas->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </section>
    </body>
</x-app-layout>