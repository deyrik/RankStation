<div class="mb-2">
    <form action="{{ $route }}" method="post">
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
        </div>
        <button class="btn btn-primary btn-sm mt-3">Salvar</button>
        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary btn-sm mt-3">Cancelar</a>
    </form>
</div>
