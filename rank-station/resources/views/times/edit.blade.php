<x-layout title="Alterar o time '{{$time->nome}}'">
    <x-times.form :route="route('times.update', $time->id)"
                  :time="$time" :update="true"
                  :nome="$time->nome"
                  :tecnicos="$tecnicos"></x-times.form>
</x-layout>


