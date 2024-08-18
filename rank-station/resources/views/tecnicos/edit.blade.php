<x-layout title="Alterar o time '{{$tecnico->nome}}'">
    <x-tecnicos.form :route="route('tecnicos.update', $tecnico->id)" :nome="$tecnico->nome" :update="true"></x-tecnicos.form>
</x-layout>
