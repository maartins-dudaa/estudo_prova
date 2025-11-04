<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card principal --}}
            <div class="card shadow-lg border-light rounded">
                <div class="card-header text-center fw-bold text-info mb-1">
                    <h4>⚙️ Painel de Controle - Produtos</h4>
                </div>

                <div class="card-body text-center">
                    {{-- Boas-vindas --}}
                    <h5 class="fw-semibold mb-4 text-secondary">
                        Bem-vindo, <span class="text-info">{{ $usuario->name }}</span>!
                    </h5>

                    {{-- Botões de acesso --}}
                    <div class="d-grid gap-3 col-md-8 mx-auto">
                        <a href="{{ route('produto.create') }}" class="btn btn-outline-info fw-semibold">
                            🧾 Cadastro de Produtos
                        </a>

                        <a href="{{ route('estoque') }}" class="btn btn-outline-success fw-semibold">
                            📦 Gestão de Estoque
                        </a>

                       

                        <button wire:click="logout" class="btn btn-outline-danger fw-semibold">
                            🚪 Sair
                        </button>
                    </div>
                </div>

                <div class="card-footer text-center text-muted small">
                    © {{ date('Y') }} TechStore — Painel Administrativo
                </div>
            </div>
        </div>
    </div>
</div>
