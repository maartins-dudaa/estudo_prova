<?php

namespace App\Livewire;

use App\Models\GestaoEstoque as ModelsGestaoEstoque;
use App\Models\Produto;
use Livewire\Component;

class GestaoEstoque extends Component
{

     public $produto_id;
    public $tipo;
    public $quantidade;
    public $data_movimentacao;
    public $mensagem;

      public function salvarGestao()
    {
        $this->validate([
            'produto_id' => 'required|exists:produtos,id',
            'tipo' => 'required|in:entrada,saida',
            'quantidade' => 'required|integer|min:1',
            'data_movimentacao' => 'required|date',
        ]);

        $produto = Produto::find($this->produto_id);

        // Atualiza o estoque conforme o tipo
        if ($this->tipo === 'entrada') {
            $produto->quant_estoque += $this->quantidade;
        } else {
            $produto->quant_estoque -= $this->quantidade;

            // Verifica se o estoque está abaixo do mínimo
            if ($produto->quant_estoque < $produto->quant_min) {
                session()->flash('alerta', '⚠️ Estoque do produto "' . $produto->nome . '" está abaixo do mínimo!');
            }
        }

        $produto->save();

        ModelsGestaoEstoque::create([
            'produto_id' => $this->produto_id,
            'tipo' => $this->tipo,
            'quantidade' => $this->quantidade,
            'data_movimentacao' => $this->data_movimentacao,
        ]);

        $this->reset(['tipo', 'quantidade', 'data_movimentacao']);
        $this->mensagem = 'Movimentação registrada com sucesso!';
    }







    public function render()

    {
        $produtos = Produto::orderBy('nome', 'asc')->get();
        return view('livewire.gestao-estoque', compact('produtos'));
    }
}
