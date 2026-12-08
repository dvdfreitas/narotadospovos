<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersonSeeder extends Seeder
{
    /**
     * O username identifica a pessoa, e é único na tabela: correr o seeder
     * outra vez actualiza o que mudou em vez de rebentar na chave.
     */
    private function pessoa(array $dados): void
    {
        Person::updateOrCreate(['username' => $dados['username']], $dados);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->pessoa([
            'name' => 'David Freitas',
            'username' => 'david_freitas',
            'email' => 'dvdfreitas@gmail.com',
            'phone' => '+351935566333'
        ]);

        $this->pessoa([
            'name' => 'Susana Antunes',
            'username' => 'susana_antunes',
        ]);

        $this->pessoa([
            'name' => 'Tito Baião',
            'username' => 'tito_baiao',
        ]);

        $this->pessoa([
            'name' => 'Fernando Pinheio',
            'username' => 'fernando_pinheiro',
        ]);

        $this->pessoa([
            'name' => 'Teresa Pinheiro',
            'username' => 'teresa_pinheiro',
        ]);

        $this->pessoa([
            'name' => 'Octávio Coelho',
            'username' => 'octavio_coelho',
        ]);

        $this->pessoa([
            'name' => 'Anabela Bandeira',
            'username' => 'anabela_bandeira',
        ]);

        $this->pessoa([
            'name' => 'Ivone Vasco',
            'username' => 'ivone_vasco',
        ]);

        $this->pessoa([
            'name' => 'Alcina',
            'username' => 'alcina',
        ]);

        $this->pessoa([
            'name' => 'Vitor Carvalho',
            'username' => 'vitor_carvalho',
        ]);

        $this->pessoa([
            'name' => 'Mário Gouveia',
            'username' => 'mario_gouveia',
        ]);

        $this->pessoa([
            'name' => 'Constança Gouveia',
            'username' => 'constanca_gouveia',
        ]);

        $this->pessoa([
            'name' => 'Ângelo Esteves',
            'username' => 'angelo_esteves',
        ]);

        $this->pessoa([
            'name' => 'Ana Campos',
            'username' => 'ana_campos',
        ]);

        $this->pessoa([
            'name' => 'Ana Coelho',
            'username' => 'ana_coelho',
        ]);

        $this->pessoa([
            'name' => 'Beatriz Moreira',
            'username' => 'beatriz_moreira',
        ]);

        $this->pessoa([
            'name' => 'Daniel Carvalho',
            'username' => 'daniel_carvalho',
        ]);

        $this->pessoa([
            'name' => 'Diogo Queirós',
            'username' => 'diogo_queiros',
        ]);

        $this->pessoa([
            'name' => 'Inês Pinto',
            'username' => 'ines_pinto',
        ]);

        $this->pessoa([
            'name' => 'José Borges',
            'username' => 'jose_borges',
        ]);

        $this->pessoa([
            'name' => 'Luana Carrola',
            'username' => 'luana_carrola',
        ]);

        $this->pessoa([
            'name' => 'Luís Silva',
            'username' => 'luis_silva',
        ]);

        $this->pessoa([
            'name' => 'Luísa Pinto',
            'username' => 'luisa_pinto',
        ]);

        $this->pessoa([
            'name' => 'Mariana Moutinho',
            'username' => 'mariana_moutinho',
        ]);

        $this->pessoa([
            'name' => 'Paulo Mendes',
            'username' => 'paulo_mendes',
        ]);

        $this->pessoa([
            'name' => 'Pedro Paiva',
            'username' => 'pedro_paiva',
        ]);

        $this->pessoa([
            'name' => 'Renato Santos',
            'username' => 'renato_santos',
        ]);

        $this->pessoa([
            'name' => 'Rodrigo Faria',
            'username' => 'rodrigo_faria',
        ]);

        $this->pessoa([
            'name' => 'Sérgio Fonseca',
            'username' => 'sergio_fonseca',
        ]);

        $this->pessoa([
            'name' => 'Zita',
            'username' => 'zita',
        ]);

        $this->pessoa([
            'name' => 'Sembé Djessi',
            'username' => 'sembe_djessi',
            'description' => 'Diretor da escola "Sembé Djessi"',
        ]);

        $this->pessoa([
            'name' => 'Daniel Paulo Martins',
            'username' => 'daniel_paulo_martins',
            'description' => 'Formador do centro de informática',
        ]);

        // Estudantes Catió

        $this->pessoa([
            'name' => 'Binta Silá',
            'phone' => '+351 930 540 442',
            'username' => 'binta_sila',
            'birth_date' => '2004-12-29',
            'description' => 'Em Catió estudava em no Centro educacional São Bento. Em Portugal é estudante de Técnico de cozinha e pastelaria na Escola profissional de agricultura (EPA) Carvalhais',
        ]);

        $this->pessoa([
            'name' => 'Dino Nassalú',
            'username' => 'dino_nassalu',
            'phone' => '+351 929 247 751',
            'birth_date' => '2005-01-11',
            'description' => 'Escola profissional de agricultura e desenvolvimento rural.',
        ]);

        $this->pessoa([
            'name' => 'Hedigar Cá',
            'username' => 'hedigar_ca',
            'birth_date' => '2004-11-11',
            'phone' => '+351 930 540 483',
            'description' => 'Na Guiné-Bissau, estudava no Liceu sectorial de Como. Em Portugal, EPA CARVALHAIS. estou a estudar vitivinicultura.',
        ]);

        $this->pessoa([
            'name' => 'Sadú Baldé',
            'username' => 'sadu_balde',
            'birth_date' => '2005-02-12',
            'phone' => '+351 929 247 752',
            'description' => 'Na Guiné-Bissau, era estudante CANHE NAN TUNGUÊ. Em Portugal, estuda Turismo Ambiental e Rural na E.P.A. (Escola profissional de Agricultura) de Mirandela.  estudante Técnico de Informática de Gestão',
        ]);

        $this->pessoa([
            'name' => 'Mariama Siré Djaló',
            'username' => 'mariama_sire_djalo',
            'birth_date' => '2003-09-20',
            'phone' => '+351 930 540 496',
            'description' => 'Estudante no curso Técnico de Apoio Familiar e de Apoio à Comunidade no Instituto do emprego e de formação profissional (IEFP) de Mirandela. Perdeu a mãe (Djenabu Culubali) com 15 anos por asma, e o pai (Braima Djaló) com 17 anos.',
        ]);

        $this->pessoa([
            'name' => 'Olívio Na Teinha',
            'phone' => '+351 929 247 757',
            'username' => 'olivio_na_teinha',
            'birth_date' => '2003-08-19',
            'description' => 'Estuda curso de técnico de apoio familiar e a comunidade no Instituto do Emprego e Formação Profissional (IEFP) de Mirandela',
        ]);

        $this->pessoa([
            'name' => 'Roberto Na Sanha',
            'username' => 'roberto_na_sanha',
            'phone' => '+351 930 540 454',
            'birth_date' => '2004-03-04',
            'description' => 'Estudante Técnico de Mecatrónica Automóvel',
        ]);

        $this->pessoa([
            'name' => 'Tânia Na Massé',
            'username' => 'tania_na_masse',
            'phone' => '+351 920 405 633',
            'birth_date' => '2004-02-22',
            'description' => 'Na Guiné-Bissau, estudava no Liceu sectorial de Como. ',
        ]);

        $this->pessoa([
            'name' => 'Titina Na Tchiba',
            'username' => 'titina_na_tchiba',
            'phone' => '+351 930 540 488',
            'birth_date' => '2001-09-05',
            'description' => 'Na Guiné-Bissau, estudava no Liceu regional Areolino cruz Catió. Estudante Técnico de Informática de Gestão',
        ]);



    }
}
