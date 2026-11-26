<?php

namespace App\Livewire;

use App\Models\Cadastro as ModelsCadastro;
use Livewire\Component;

class Cadastro extends Component
{
    public $nome;
    public $email;
    public $senha;

    public function save(){
        ModelsCadastro::create([
            'nome' => $this->nome,
            'email' => $this->email,
            'senha' => $this->senha
            
        ]);
        session()->flash('success','Cadastrado');
    }

    public function render()
    {
        return view('livewire.cadastro');
    }
}
