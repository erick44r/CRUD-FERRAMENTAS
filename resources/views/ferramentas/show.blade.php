@extends('adminlte::page')

@section('title', 'Detalhes da Ferramenta')

@section('content_header')
    <h1>Detalhes: {{ $ferramenta->nome }}</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">Nome</th>
                    <td>{{ $ferramenta->nome }}</td>
                </tr>
                <tr>
                    <th>Marca</th>
                    <td>{{ $ferramenta->marca }}</td>
                </tr>
                <tr>
                    <th>Categoria</th>
                    <td>{{ $ferramenta->categoria }}</td>
                </tr>
                <tr>
                    <th>Descrição</th>
                    <td>{{ $ferramenta->descricao ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Preço</th>
                    <td>R$ {{ number_format($ferramenta->preco, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Quantidade</th>
                    <td>{{ $ferramenta->quantidade }}</td>
                </tr>
                <tr>
                    <th>Imagem</th>
                    <td>
                        @if($ferramenta->imagem)
                            <img src="{{ Storage::url($ferramenta->imagem) }}"
                                 width="200" style="border-radius: 8px; border: 2px solid #e8820c;">
                        @else
                            <span class="text-muted">Sem imagem.</span>
                        @endif
                    </td>
                </tr>
            </table>

            <a href="{{ route('ferramentas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('ferramentas.edit', $ferramenta) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
        </div>
    </div>

@stop

@section('css')
<style>
.main-sidebar { background: #0a0e1a !important; }
.brand-link { background: #0d1b2e !important; border-bottom: 2px solid #e8820c !important; pointer-events: none !important; }
.brand-link .brand-text { color: #e8820c !important; font-weight: 700 !important; }
.brand-image { display: none !important; }
.sidebar .nav-link { color: #c8d8f0 !important; border-radius: 8px !important; margin: 3px 8px !important; }
.sidebar .nav-link:hover, .sidebar .nav-link.active { background: #e8820c !important; color: #fff !important; }
.sidebar .nav-link .nav-icon { color: #e8820c !important; }
.sidebar .nav-link:hover .nav-icon, .sidebar .nav-link.active .nav-icon { color: #fff !important; }
.main-header.navbar { background: #0d1b2e !important; border-bottom: 2px solid #e8820c !important; }
.main-header .nav-link, .main-header span { color: #c8d8f0 !important; }
.content-wrapper { background: #0b111c !important; }
.content-header h1 { color: #fff !important; font-weight: 700 !important; border-left: 4px solid #e8820c; padding-left: 12px; }
.card { background: #0d1b2e !important; border: 1px solid #1e4080 !important; border-radius: 12px !important; box-shadow: 0 4px 20px rgba(0,0,0,0.3) !important; }
.table { color: #c8d8f0 !important; }
.table th { background: #0a0e1a !important; color: #e8820c !important; }
.table td, .table th { border-color: #1e4080 !important; vertical-align: middle !important; }
.btn-warning { background: #e8820c !important; border-color: #e8820c !important; color: #fff !important; border-radius: 8px !important; }
.btn-warning:hover { background: #f59a2e !important; color: #fff !important; }
.btn-secondary { background: #1a3a6b !important; border-color: #1a3a6b !important; color: #fff !important; border-radius: 8px !important; }
.text-muted { color: #6b8099 !important; }
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: #0a0e1a; }
::-webkit-scrollbar-thumb { background: #e8820c; border-radius: 3px; }
</style>
@stop

@section('js')
<script>
document.querySelectorAll('a[href*="logout"]').forEach(function(link) {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("logout") }}';
        var csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    });
});
</script>
@stop
