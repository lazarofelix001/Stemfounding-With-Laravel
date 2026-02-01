@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mi Monedero</span>
                    <a href="{{ route('investor.projects.index') }}" class="btn btn-secondary btn-sm">Volver</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-animated">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-animated">{{ session('error') }}</div>
                    @endif

                    <div class="text-center mb-4">
                        <h2>Saldo Disponible</h2>
                        <h1 class="display-3 text-success">€{{ number_format(Auth::user()->wallet, 2) }}</h1>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    Añadir Fondos
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('investor.wallet.add') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="add_amount" class="form-label">Cantidad (€)</label>
                                            <input type="number"
                                                   step="0.01"
                                                   class="form-control"
                                                   id="add_amount"
                                                   name="amount"
                                                   min="1"
                                                   required>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100" onclick="handleWallet(this)">
                                            Añadir Dinero
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <button type="submit" class="btn btn-warning w-100" onclick="handleWallet(this)">
                                    Retirar Dinero
                                </button>
                                <div class="card-body">
                                    <form action="{{ route('investor.wallet.withdraw') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="withdraw_amount" class="form-label">Cantidad (€)</label>
                                            <input type="number"
                                                   step="0.01"
                                                   class="form-control"
                                                   id="withdraw_amount"
                                                   name="amount"
                                                   min="1"
                                                   max="{{ Auth::user()->wallet }}"
                                                   required>
                                            <small class="text-muted">Máximo: €{{ number_format(Auth::user()->wallet, 2) }}</small>
                                        </div>
                                        <button type="submit" class="btn btn-warning w-100">
                                            Retirar Dinero
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <strong>Nota:</strong> Las transacciones son simuladas. No se procesará ningún pago real.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function handleInvest(form) {
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Procesando...';
    return true;
}
</script>

@endsection

