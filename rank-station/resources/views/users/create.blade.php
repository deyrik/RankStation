<x-layout title="Novo Usuário">
    <form method="post">
        @csrf
        <div class="form-group">
            <label id="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name" class="form-control">
        </div>
        <div class="form-group">
            <label id="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        <div class="form-group">
            <label id="password" class="form-label">Senha</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary mt-3">Registrar</button>
        <a href="{{ route('times.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</x-layout>
