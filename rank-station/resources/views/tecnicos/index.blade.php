<x-layout title="Técnicos" :mensagem="$mensagemSucesso">
    @auth()
        <a autofocus href="{{ route('tecnicos.create') }}" class="btn btn-dark mb-2">Adicionar</a>
    @endauth
    <ul class="list-group">
        @foreach ($tecnicos as $tecnico)
            <li class="list-group-item">
                <div class="row mb-2">
                    <div class="col-6">{{ $tecnico->nome }}</div>
                    <div class="col-5">{{ $tecnico->time->nome ?? 'Desempregado!' }}</div>
                    @auth()
                        <div class="col-auto d-flex">
                            <a href="{{ route('tecnicos.edit', $tecnico->id) }}"
                               class="btn btn-primary btn-sm">E</a>
                            <form action="{{route('tecnicos.destroy', $tecnico->id)}}"
                                  method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm ms-2">X</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </li>
        @endforeach
    </ul>
</x-layout>
