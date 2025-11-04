<div class="mt-5">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-lg border-0 rounded-4"
                    style="background: linear-gradient(145deg, #f5f3ff, #eef2ff); border: 2px solid #c4b5fd;">
                    
                    <div class="card-header text-center fw-bold mb-1 rounded-top-4"
                        style="background: linear-gradient(90deg, #7c3aed, #3b82f6); color: white;">
                        <h4>✨ Cadastro de Produtos</h4>
                    </div>

                    <div class="card-body px-4 py-4">

                        <form wire:submit.prevent="store">
                            <div class="mb-3">
                                <label for="nome" class="form-label fw-semibold text-primary">Nome</label>
                                <input type="text" class="form-control border-0 shadow-sm" id="nome"
                                    wire:model.defer="nome" placeholder="Ex: Computador Gamer..."
                                    style="background-color: #f8f9ff; border-left: 4px solid #7c3aed;">
                                @error('nome')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="descricao" class="form-label fw-semibold text-primary">Descrição</label>
                                <input type="text" class="form-control border-0 shadow-sm" id="descricao"
                                    wire:model.defer="descricao" placeholder="Digite aqui..."
                                    style="background-color: #f8f9ff; border-left: 4px solid #7c3aed;">
                                @error('descricao')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="preco" class="form-label fw-semibold text-primary">Preço</label>
                                <input type="text" class="form-control border-0 shadow-sm" id="preco"
                                    wire:model.defer="preco" placeholder="Ex: 1999.90"
                                    style="background-color: #f8f9ff; border-left: 4px solid #3b82f6;">
                                @error('preco')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="quant_estoque" class="form-label fw-semibold text-primary">
                                    Quantidade em Estoque
                                </label>
                                <input type="number" class="form-control border-0 shadow-sm" id="quant_estoque"
                                    wire:model.defer="quant_estoque" placeholder="Ex: 50"
                                    style="background-color: #f8f9ff; border-left: 4px solid #3b82f6;">
                                @error('quant_estoque')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="quant_min" class="form-label fw-semibold text-primary">
                                    Quantidade Mínima
                                </label>
                                <input type="number" class="form-control border-0 shadow-sm" id="quant_min"
                                    wire:model.defer="quant_min" placeholder="Ex: 5"
                                    style="background-color: #f8f9ff; border-left: 4px solid #3b82f6;">
                                @error('quant_min')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn fw-bold shadow-sm"
                                    style="background: linear-gradient(90deg, #7c3aed, #3b82f6);
                                           border: none;
                                           color: white;
                                           transition: 0.3s;">
                                    💾 Salvar Produto
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer text-center small text-muted rounded-bottom-4"
                        style="background-color: #ede9fe;">
                        © {{ date('Y') }} TechStore — Sistema de Cadastro de Produtos
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
