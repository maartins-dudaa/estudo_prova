<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{

    public $produtoId;
    public $nome;
    public $descricao;
    public $preco;
    public $quant_estoque;
    public $quant_min;

    public function mount($id)
    {
        $produto = Produto::find($id);

        if ($produto == null) {
            return redirect()->route('produto.index');
        }
        $this->produtoId = $produto->id;
        $this->nome = $produto->nome;
        $this->descricao = $produto->descricao;
        $this->preco = $produto->preco;
        $this->quant_estoque = $produto->quant_estoque;
        $this->quant_min = $produto->quant_min;
    }

    public function salvar()
    {
        $produto = Produto::find($this->produtoId);

        $produto->update([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quant_estoque' => $this->quant_estoque,
            'quant_min' => $this->quant_min
        ]);

        return redirect()->route('produto.index');
    }




    public function render()
    {
        return view('livewire.produtos.produto-edit');
    }
}
