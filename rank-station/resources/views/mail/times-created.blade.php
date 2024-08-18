@component('mail::message')
    # {{ $nomeTime }} criado

    O time {{ $nomeTime }} foi criado e será treinado por {{ $nomeTecnico }}.

    Acesse aqui:
    @component('mail::button', ['url' => route('times.index')])
        Ver time
    @endcomponent
@endcomponent


