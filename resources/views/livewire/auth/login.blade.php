<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-light rounded">
                
                {{-- Cabeçalho --}}
                <div class="card-header text-center fw-bold text-info mb-1">
                    <h4>🔌 Login </h4>
                </div>

                {{-- Corpo --}}
                <div class="card-body">
                    {{-- Exibe erro de login --}}
                    @if ($erro)
                        <div class="alert alert-danger text-center py-2">
                            {{ $erro }}
                        </div>
                    @endif

                    {{-- Formulário de Login --}}
                    <form wire:submit.prevent="login">

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" id="email" class="form-control" wire:model.defer="email"
                                placeholder="exemplo@techstore.com">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Senha</label>
                            <input type="password" id="password" class="form-control" wire:model.defer="password"
                                placeholder="Digite sua senha">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-info fw-semibold">
                                Entrar
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Rodapé --}}
                <div class="card-footer text-center text-muted small">
                    © {{ date('Y') }} TechStore — Todos os direitos reservados.
                </div>
            </div>
        </div>
    </div>
</div>
