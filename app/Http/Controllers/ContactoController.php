<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactoController extends Controller
{
    public function mostrar()
    {
        return view('contactos');
    }

    public function enviar(Request $request)
    {
        $dados = $request->validate([
            'nome'     => ['required', 'string', 'min:3', 'max:80'],
            'email'    => ['required', 'email', 'max:120'],
            'assunto'  => ['required', 'string', 'min:3', 'max:120'],
            'mensagem' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'nome.required'     => 'Diga-nos o seu nome.',
            'nome.min'          => 'O nome deve ter pelo menos :min caracteres.',
            'email.required'    => 'Indique o seu email para podermos responder.',
            'email.email'       => 'Esse email não parece válido.',
            'assunto.required'  => 'Indique o assunto.',
            'mensagem.required' => 'Escreva a sua mensagem.',
            'mensagem.min'      => 'A mensagem deve ter pelo menos :min caracteres.',
        ]);

        try {
            Mail::raw(
                "De: {$dados['nome']} <{$dados['email']}>\n\n{$dados['mensagem']}",
                function ($mensagem) use ($dados) {
                    $mensagem->to(config('mail.from.address'))
                        ->replyTo($dados['email'], $dados['nome'])
                        ->subject('[Afinado] ' . $dados['assunto']);
                }
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('erro', 'Não foi possível enviar a mensagem agora. Tente novamente dentro de instantes.');
        }

        return back()->with('sucesso', 'Mensagem enviada. Respondemos assim que possível.');
    }
}
