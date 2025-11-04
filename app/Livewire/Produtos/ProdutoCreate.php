<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;
use Livewire\WithPagination;

class ProdutoCreate extends Component
{
   
    public $nome;
    public $descricao;
    public $preco;
    public $quant_estoque;
    public $quant_min;

    use WithPagination;

   

    public $perPage = 15;

    
    protected $queryString = [
        'perPage' => ['except' => 15],
    ];

    protected $rules = [
        'nome' => 'required',
        'descricao' => 'required',
        'preco' => 'required|numeric',
        'quant_estoque' => 'required|integer|min:0',
        'quant_min' => 'required|integer|min:0',
    ];

    protected $messages = [
        'required' => 'Esse campo é obrigatório.',
        'preco.numeric' => 'O preço deve ser um número válido.',
        'quant_estoque.integer' => 'O valor deve ser um número inteiro.',
        'quant_min.integer' => 'O valor deve ser um número inteiro.',
    ];

   
    public function store()
    {
        $this->validate();

        Produto::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quant_estoque' => $this->quant_estoque,
            'quant_min' => $this->quant_min,
        ]);

        


       return redirect()->route('produto.index');
    }

    public function render()
    {
        return view('livewire.produtos.produto-create');
    }

}
