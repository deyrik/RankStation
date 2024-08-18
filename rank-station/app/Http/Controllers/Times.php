<?php
namespace App\Http\Controllers;

use App\Http\Middleware\Autenticador;
use App\Http\Requests\TimesFormRequest;
use App\Mail\TimesCreated;
use App\Models\Tecnico;
use App\Models\Time;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class Times extends Controller
{
    public function __construct()
    {
        $this->middleware(Autenticador::class)->except(['index']);
    }

    public function index(Request $request){
        $times = Time::all();
        $mensagemSucesso = $request->session()->get('mensagem');
        return view('times.index')
            ->with(compact('times', 'mensagemSucesso'));
    }

    public function create()
    {
        $tecnicos = Tecnico::all();
        return view('times.create')
            ->with(compact('tecnicos'));
    }

    public function store(TimesFormRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $escudoPath = $request->file('escudo')
                ->store('times_escudo', 'public');
            $data['escudo'] = $escudoPath;
            $time = Time::create($data);
            DB::commit();

            $email = new TimesCreated(
                $time->nome,
                $time->tecnico->nome,
            );
            Mail::to($request->user())->send($email);

            return to_route('times.index')
                ->with('mensagem', "Time '$time->nome' cadastrado com sucesso!");
        } catch (Throwable $th) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors('Houve um erro ao cadastrar o time. Por favor, tente novamente.')
                ->withInput();
        }
    }

    public function destroy(Time $time)
    {
        Storage::disk('public')->delete($time->escudo);
        $time->delete();
        return to_route('times.index')
            ->with('mensagem', "Time '$time->nome' excluído com sucesso!");
    }

    public function edit(Time $time)
    {
        $tecnicos = Tecnico::all();
        return view('times.edit')
            ->with(compact('time', 'tecnicos'));
    }

    public function update(TimesFormRequest $request, Time $time)
    {
        $escudoPath = $request->file('escudo')
            ->store('times_escudo', 'public');
        $time->escudo = $escudoPath;
        $time->update($request->except('escudo'));
        return to_route('times.index')
            ->with('mensagem', "Time '$time->nome' alterado com sucesso!");
    }
}
