<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FerramentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ferramentas = [
            [
                'nome' => 'Chave de Fenda',
                'marca' => 'Stanley',
                'categoria' => 'Ferramentas Manuais',
                'descricao' => 'Chave de fenda de alta qualidade para uso doméstico e profissional.',
                'preco' => 19.99,
                'quantidade' => 50,
                'imagem' => null,
            ],
            
            [
                'nome' => 'Martelo',
                'marca' => 'Vonder',
                'categoria' => 'Ferramentas Manuais',
                'descricao' => 'Martelo resistente para trabalhos de construção e reparo.',
                'preco' => 29.99,
                'quantidade' => 30,
                'imagem' => null,
            ],

            [
                'nome' => 'Serra Elétrica',
                'marca' => 'Bosch',
                'categoria' => 'Ferramentas Elétricas',
                'descricao' => 'Serra elétrica potente para cortes precisos em madeira e metal.',
                'preco' => 199.99,
                'quantidade' => 20,
                'imagem' => null,
            ],

            [
                'nome' => 'Parafusadeira',
                'marca' => 'DeWalt',
                'categoria' => 'Ferramentas Elétricas',
                'descricao' => 'Parafusadeira sem fio para montagem rápida e eficiente.',
                'preco' => 149.99,
                'quantidade' => 25,
                'imagem' => null,
            ],

            [
                'nome' => 'Alicate',
                'marca' => 'Tramontina',
                'categoria' => 'Ferramentas Manuais',
                'descricao' => 'Alicate multiuso para cortes e aperto de materiais diversos.',
                'preco' => 24.99,
                'quantidade' => 40,
                'imagem' => null,
            ],
        ];
    }
}
