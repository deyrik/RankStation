<x-layout title="Times" :mensagem="$mensagemSucesso">
    @auth()
        <a href="{{ route('times.create') }}" class="btn btn-dark mb-2">Adicionar</a>
    @endauth
    <ul class="list-group">
        @foreach ($times as $time)
            <li class="list-group-item">
                <div class="row mb-2">
                    <div class="col-2">
                        <img src="{{ asset('storage/' . $time->escudo) }}"
                             alt="Escudo do time!"
                             style="width: auto; height: 30px;"
                             class="img-thumbnail img-fluid">
                    </div>
                    <div class="col-5">{{ $time->nome }}</div>
                    <div class="col-4">{{ $time->tecnico->nome }}</div>
                    @auth()
                        <div class="col-auto d-flex">
                            <a href="{{ route('times.edit', $time->id) }}"
                               class="btn btn-primary btn-sm ms-2">E</a>
                            <form action="{{route('times.destroy', $time->id)}}"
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
