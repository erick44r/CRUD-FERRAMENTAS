@extends('adminlte::page')

@section('title', 'Ferramentas')

@section('content_header')
    <h1>Lista de Ferramentas</h1>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('ferramentas.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Nova Ferramenta
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Marca</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Qtd</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ferramentas as $ferramenta)
                        <tr>
                            <td>{{ $ferramenta->id }}</td>
                            <td>
                                @if($ferramenta->imagem)
                                    <img src="{{ Storage::url($ferramenta->imagem) }}"
                                         width="60" height="60"
                                         style="object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $ferramenta->nome }}</td>
                            <td>{{ $ferramenta->marca }}</td>
                            <td>{{ $ferramenta->categoria }}</td>
                            <td>R$ {{ number_format($ferramenta->preco, 2, ',', '.') }}</td>
                            <td>{{ $ferramenta->quantidade }}</td>
                            <td>
                                <a href="{{ route('ferramentas.show', $ferramenta) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('ferramentas.edit', $ferramenta) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('ferramentas.destroy', $ferramenta) }}"
                                      method="POST" style="display:inline"
                                      onsubmit="return confirm('Tem certeza que deseja excluir?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Nenhuma ferramenta cadastrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="paginacao-container d-flex justify-content-center mt-3">
                {{ $ferramentas->links('pagination::bootstrap-4') }}
            </div>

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
.card-header { background: #0a0e1a !important; border-bottom: 1px solid #e8820c !important; border-radius: 12px 12px 0 0 !important; }
.table { color: #c8d8f0 !important; }
.table thead.thead-dark th { background: #0a0e1a !important; color: #e8820c !important; border-color: #1e4080 !important; text-transform: uppercase !important; font-size: 0.78rem !important; letter-spacing: 0.08em !important; }
.table td, .table th { border-color: #1e4080 !important; vertical-align: middle !important; }
.table-striped tbody tr:nth-of-type(odd) { background: #0b111c !important; }
.table-striped tbody tr:nth-of-type(even) { background: #0d1b2e !important; }
.table-hover tbody tr:hover { background: #1a3a6b !important; color: #fff !important; }
.btn-primary { background: #e8820c !important; border-color: #e8820c !important; font-weight: 600 !important; border-radius: 8px !important; }
.btn-primary:hover { background: #f59a2e !important; border-color: #f59a2e !important; }
.btn-warning { background: #e8820c !important; border-color: #e8820c !important; color: #fff !important; border-radius: 8px !important; }
.btn-warning:hover { background: #f59a2e !important; color: #fff !important; }
.btn-secondary { background: #1a3a6b !important; border-color: #1a3a6b !important; color: #fff !important; border-radius: 8px !important; }
.btn-danger { border-radius: 8px !important; }
.btn-info { border-radius: 8px !important; }
.form-control { background: #0a0e1a !important; border: 1px solid #1e4080 !important; color: #fff !important; border-radius: 8px !important; }
.form-control:focus { border-color: #e8820c !important; box-shadow: 0 0 0 0.2rem rgba(232,130,12,0.25) !important; }
.form-control::placeholder { color: #6b8099 !important; }
label { color: #c8d8f0 !important; font-weight: 600 !important; }
.alert-success { background: #0d2e1a !important; border-color: #e8820c !important; color: #4dff91 !important; border-radius: 8px !important; }
.alert-danger { background: #2e0d0d !important; border-color: #c0392b !important; color: #ff6b6b !important; border-radius: 8px !important; }
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: #0a0e1a; }
::-webkit-scrollbar-thumb { background: #e8820c; border-radius: 3px; }


.paginacao-container .pagination { margin-bottom: 0; }
.paginacao-container .page-item .page-link { background-color: #0a0e1a !important; border-color: #1e4080 !important; color: #e8820c !important; transition: all 0.3s ease; }
.paginacao-container .page-item:hover .page-link { background-color: #1a3a6b !important; color: #fff !important; }
.paginacao-container .page-item.active .page-link { background-color: #e8820c !important; border-color: #e8820c !important; color: #fff !important; }
.paginacao-container .page-item.disabled .page-link { background-color: #0d1b2e !important; border-color: #1e4080 !important; color: #6b8099 !important; }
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
