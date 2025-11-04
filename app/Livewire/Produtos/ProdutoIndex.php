<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{
    public function render()
    {
        $produtos = Produto::all();
        return view('livewire.produtos.produto-index', compact('produtos'));
    }
    
    public function delete($id)
{
    $produto = Produto::find($id);

    if ($produto) {
        $produto->delete();
        session()->flash('message', 'Produto excluído com sucesso!');
    } else {
        session()->flash('error', 'Produto não encontrado.');
    }
}
}
