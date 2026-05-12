@extends('main')

@section('titulo', 'Novo produto')

@section('conteudo')
<h1>Novo Produto</h1>
@if($errors->any())
<div class="alert alert-danger">
    @foreach ($errors->all() as $mensagem)
        ⚠️ {{ $mensagem }} <br>
    @endforeach
</div>
@endif

<form method="POST" action="{{ route('prod.salvar') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-floating mb-3">
    <input type="text" class="form-control" id="nome" placeholder="Nome" name="nome" value="{{ old('nome') }}">
    <label for="nome">Nome</label>
    </div>
    <div class="form-floating mb-3">
    <input type="number" class="form-control" id="estoque" placeholder="Estoque" name="estoque" value="{{ old('estoque') }}">
    <label for="estoque">Estoque</label>
    </div>
    <div class="form-floating mb-3">
    <input type="number" class="form-control" id="valor" placeholder="Valor" step="0.01" name="valor" value="{{ old('valor') }}">
    <label for="valor">Valor</label>
    </div>
    <select name="categoria_id" class="form-select mb-3" aria-label="Default select example">
    @foreach($categorias as $c)
    <option value="{{ $c->id }}" {{ (old('categoria_id') == $c->id ? 'selected': '')}} >{{ $c->nome }}</option>
    @endforeach
    </select>
    <input type="file" name="imagem"><br>
    <input type="submit" value="Salvar" 
        class="mt-3 btn btn-success" />
</form>
@endsection