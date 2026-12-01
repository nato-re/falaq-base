<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Models\Pergunta;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class PerguntaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'nato-re',
            'email' => 'nato-re@gmail.com',
            'password' => Hash::make('12341234'),
            'github_username' => 'nato-re',
        ]);

        // o usuário seed passa a ser o organizador dos eventos criados pelo EventoSeeder
        Evento::whereNull('user_id')->update(['user_id' => $user->id]);

        $eventoPrincipal = Evento::create([
            'titulo'      => 'Palestra Principal: O Futuro da Computação em Nuvem',
            'descricao'   => 'Evento corporativo de tecnologia com 500 participantes simultâneos.',
            'data_evento' => Carbon::now(),
        ]);


        // Injeta 5.000 perguntas de teste no evento principal para simular a carga pesada
        $perguntas = [];
        $agora = Carbon::now();

        for ($i = 1; $i <= 5000; $i++) {
            $perguntas[] = [
                'evento_id'  => 1,
                'user_id'    => $user->id,
                'is_public'  => true,
                'texto'      => "Pergunta de teste #{$i}: Como a arquitetura lida com alta demanda de acessos simultâneos?",
                'status'     => 'pendente',
                'created_at' => $agora->copy()->subSeconds(5000 - $i),
                'updated_at' => $agora->copy()->subSeconds(5000 - $i),
            ];

            if ($i % 500 === 0) {
                Pergunta::insert($perguntas);
                $perguntas = [];
            }
        }

        // Injeta 5 perguntas no evento secundário
        for ($j = 1; $j <= 5; $j++) {
            Pergunta::create([
                'evento_id'  => 2,
                'texto'      => "Pergunta do workshop #{$j}: O que é o Service Container?",
                'status'     => 'aprovado',
                'user_id'    => $user->id,
                'is_public'  => true,
            ]);
        }
    }
}
