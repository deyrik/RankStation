<x-layout title="Login">
    <form method="post">
        @csrf
        <div class="form-group">
            <label id="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        <div class="form-group">
            <label id="password" class="form-label">Senha</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary mt-3">Login</button>
        <a href="{{ route('users.register') }}" class="btn btn-secondary mt-3">Registrar</a>
    </form>
</x-layout>
