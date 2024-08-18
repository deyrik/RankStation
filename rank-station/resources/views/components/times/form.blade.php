<div class="mb-2">
    <form action="{{ $route }}" method="post" enctype="multipart/form-data">
        @csrf
        @isset($update)
            @method('PUT')
        @endisset
        <div class="row mb-2">
            <div class="col-8">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text"
                       id="nome"
                       name="nome"
                       autofocus
                       @isset($nome)
                           value="{{ $nome }}"
                       @endisset
                       class="form-control">
            </div>
            <div class="col-4">
                <label for="tecnico_id" class="form-label">Técnico:</label>
                <select id="tecnico_id" name="tecnico_id" class="form-select">
                    <option value=""></option>
                    @foreach($tecnicos as $tecnico)
                        <option
                            @isset($update)
                                {{ $tecnico->id == $time->tecnico_id ? 'selected' : '' }}
                            @endisset
                            {{ $tecnico->id == old('tecnico_id') ? 'selected' : '' }}
                            value="{{ $tecnico->id}}">
                            {{ $tecnico->nome }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-12">
                <label for="escudo" class="form-label">Escudo</label>
                <input type="file" id="escudo"
                       name="escudo" class="form-control"
                       accept="image/gif, image/jpeg, image/jpg, image/png">
            </div>
        </div>
        <button class="btn btn-primary btn-sm mt-3">Salvar</button>
        <a href="{{ route('times.index') }}" class="btn btn-secondary btn-sm mt-3">Cancelar</a>
    </form>
</div>
