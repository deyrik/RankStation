<x-layout title="Novo time">
    <x-times.form :route="route('times.store')"
                  :nome="old('nome')"
                  :tecnicos="$tecnicos"></x-times.form>
</x-layout>


