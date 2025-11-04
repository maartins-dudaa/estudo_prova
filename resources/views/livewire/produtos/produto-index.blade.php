<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <div class="col-md-6 d-flex"> <select wire:model="perPage" class="form-select me-2" style="width: 150px">
                    <option value="25">15 por página</option>
                </select> </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="col-8">
                    <h2 class="fw-bold text-info mb-1; text-center">Produtos</h2>
                </div> <a class="btn btn-info btn-sm" href="{{ route('produto.create') }}"> Cadastrar Novo Produto </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th>Quantidade Estoque</th>
                            <th>Quantidade Mínima</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produtos as $p)
                            <tr>
                                <td>{{ $p->nome }}</td>
                                <td>{{ $p->descricao }}</td>
                                <td>{{ $p->preco }}</td>
                                <td>{{ $p->quant_estoque }}</td>
                                <td>{{ $p->quant_min }}</td>
                                <td> <a class="btn btn-info btn-sm" href="{{ route('produtos.edit', $p->id) }}"> Editar
                                    </a> <a href="#" class="btn btn-danger btn-sm"
                                        wire:click.prevent="delete({{ $p->id }})"
                                        onclick="confirm('Tem certeza que deseja excluir este produto?') || event.stopImmediatePropagation()">
                                        Excluir </a> </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
