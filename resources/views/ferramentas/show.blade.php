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
