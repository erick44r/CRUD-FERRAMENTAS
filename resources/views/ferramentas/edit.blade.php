@extends('adminlte::page')

@section('title', 'Editar Ferramenta')

@section('content_header')
    <h1>Editar Ferramenta</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ferramentas.update', $ferramenta) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nome">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" id="nome"
                           class="form-control @error('nome') is-invalid @enderror"
                           value="{{ old('nome', $ferramenta->nome) }}">
                    @error('nome')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="marca">Marca <span class="text-danger">*</span></label>
                    <input type="text" name="marca" id="marca"
                           class="form-control @error('marca') is-invalid @enderror"
                           value="{{ old('marca', $ferramenta->marca) }}">
                    @error('marca')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="categoria">Categoria <span class="text-danger">*</span></label>
                    <input type="text" name="categoria" id="categoria"
                           class="form-control @error('categoria') is-invalid @enderror"
                           value="{{ old('categoria', $ferramenta->categoria) }}">
                    @error('categoria')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" id="descricao" rows="3"
                              class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $ferramenta->descricao) }}</textarea>
                    @error('descricao')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="preco">Preço (R$) <span class="text-danger">*</span></label>
                            <input type="number" name="preco" id="preco" step="0.01" min="0"
                                   class="form-control @error('preco') is-invalid @enderror"
                                   value="{{ old('preco', $ferramenta->preco) }}">
                            @error('preco')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="quantidade">Quantidade <span class="text-danger">*</span></label>
                            <input type="number" name="quantidade" id="quantidade" min="0"
                                   class="form-control @error('quantidade') is-invalid @enderror"
                                   value="{{ old('quantidade', $ferramenta->quantidade) }}">
                            @error('quantidade')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Imagem atual</label><br>
                    @if($ferramenta->imagem)
                        <img src="{{ Storage::url($ferramenta->imagem) }}"
                             width="120" style="border-radius: 8px; border: 2px solid #e8820c; margin-bottom: 8px;">
                    @else
                        <span class="text-muted">Nenhuma imagem cadastrada.</span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="imagem">Substituir imagem</label>
                    <input type="file" name="imagem" id="imagem"
                           class="form-control-file @error('imagem') is-invalid @enderror"
                           accept="image/*">
                    <small class="form-text text-muted">Deixe em branco para manter a imagem atual.</small>
                    @error('imagem')<span class="text-danger d-block">{{ $message }}</span>@enderror
                </div>

                <a href="{{ route('ferramentas.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Atualizar
                </button>
            </form>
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
.btn-warning { background: #e8820c !important; border-color: #e8820c !important; color: #fff !important; border-radius: 8px !important; }
.btn-warning:hover { background: #f59a2e !important; color: #fff !important; }
.btn-secondary { background: #1a3a6b !important; border-color: #1a3a6b !important; color: #fff !important; border-radius: 8px !important; }
.form-control { background: #0a0e1a !important; border: 1px solid #1e4080 !important; color: #fff !important; border-radius: 8px !important; }
.form-control:focus { border-color: #e8820c !important; box-shadow: 0 0 0 0.2rem rgba(232,130,12,0.25) !important; }
.form-control::placeholder { color: #6b8099 !important; }
label { color: #c8d8f0 !important; font-weight: 600 !important; }
.text-muted { color: #6b8099 !important; }
.alert-danger { background: #2e0d0d !important; border-color: #c0392b !important; color: #ff6b6b !important; border-radius: 8px !important; }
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
