<x-app-layout  title="Usuários">

    <body>
        <section class="table-section">
            <div class="table-list">

                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Ultimo Acesso</th>
                            <th>Cadastrado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr">
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    {{ $user->last_activity?->format('d/m/Y') ?? 'Sem Acesso' }}
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td><button>View</button></td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </section>
    </body>
</x-app-layout>
