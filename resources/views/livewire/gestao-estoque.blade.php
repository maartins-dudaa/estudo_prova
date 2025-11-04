<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            

            <div class="card shadow-lg border-light rounded">
                <div class="card-header text-center fw-bold text-info mb-1">
                    <h4>📦 Gestão de Estoque</h4>
                </div>

                

                <div class="card-body">
                    @if (session('alerta'))
                        <div class="alert alert-warning text-center fw-semibold">
                            {{ session('alerta') }}
                        </div>
                    @endif

                    @if ($mensagem)
                        <div class="alert alert-success text-center fw-semibold">
                            {{ $mensagem }}
                        </div>
                    @endif

                    <form wire:submit.prevent="salvarGestao">
                        <div class="mb-3">
                            <label for="produto_id" class="form-label">Produto</label>
                            <select wire:model="produto_id" id="produto_id" class="form-select">
                                <option value="">Selecione um produto</option>
                                @foreach ($produtos as $produto)
                                    <option value="{{ $produto->id }}">
                                        {{ $produto->nome }}
                                        (Estoque atual: {{ $produto->quant_estoque }})
                                    </option>
                                @endforeach
                            </select>
                            @error('produto_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Movimentação</label>
                            <select wire:model="tipo" id="tipo" class="form-select">
                                <option value="">Selecione</option>
                                <option value="entrada">Entrada</option>
                                <option value="saida">Saída</option>
                            </select>
                            @error('tipo') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantidade" class="form-label">Quantidade</label>
                            <input type="number" wire:model.defer="quantidade" id="quantidade" class="form-control"
                                placeholder="Ex: 10">
                            @error('quantidade') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="data_movimentacao" class="form-label">Data da Movimentação</label>
                            <input type="date" wire:model.defer="data_movimentacao" id="data_movimentacao" class="form-control">
                            @error('data_movimentacao') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <input class="btn btn-info mt-2 w-100" type="submit" value="Registrar Movimentação">
                    </form>
                </div>

                <div class="card-footer text-center text-muted small">
                    © {{ date('Y') }} TechStore — Gestão de Estoque
                </div>
            </div>
        </div>
    </div>
</div>
