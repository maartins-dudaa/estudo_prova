<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-light rounded">
                <div class="card-header text-center fw-bold text-info mb-1">
                    <h4>Edição de Produtos</h4>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="salvar">
                        <div class="mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="nome" wire:model.defer="nome"
                                    placeholder="EX: Computador Gamer...">
                                @error('nome')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                         <div class="mb-3">
                                <label for="descricao" class="form-label">Descrição</label>
                                <input type="text" class="form-control" id="descricao" wire:model.defer="descricao"
                                    placeholder="Digite aqui...">
                                @error('descricao')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                         <div class="mb-3">
                                <label for="preco" class="form-label">Preço</label>
                                <input type="text" class="form-control" id="preco" wire:model.defer="preco"
                                    placeholder="Ex: 1999.90">
                                @error('preco')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        <div class="mb-3">
                                <label for="quant_estoque" class="form-label">Quantidade em Estoque</label>
                                <input type="number" class="form-control" id="quant_estoque" wire:model.defer="quant_estoque"
                                    placeholder="Ex: 50">
                                @error('quant_estoque')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="quant_min" class="form-label">Quantidade Mínima</label>
                                <input type="number" class="form-control" id="quant_min" wire:model.defer="quant_min"
                                    placeholder="Ex: 5">
                                @error('quant_min')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            </div>
                        <input class="btn btn-info mt-2" type="submit" value="Salvar">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>