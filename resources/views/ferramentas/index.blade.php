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
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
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
