<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;
use App\Models\Categoria;
use App\Http\Requests\ProdutosRequest;
use Illuminate\Support\Str;

class ProdutosController extends Controller
{
    function listar(Request $req){
        $produtos = Produto::query();
        $pesquisa = "";
        $ordem = "";

        if ($req->filled('pesquisa')){
            $pesquisa = $req->input("pesquisa");
            $produtos = $produtos->where('nome', 'LIKE', "%$pesquisa%");
        }

        if ($req->filled('ordem')){
            $ordem = $req->input('ordem');
            if ($ordem == 'crescente') {
                $produtos = $produtos->orderBy('nome', 'ASC');
            } else {
                $produtos = $produtos->orderBy('nome', 'DESC');
            }
        }
        
        $produtos = $produtos->paginate(2);
        $produtos->appends([
            'pesquisa' => $pesquisa,
            'ordem' => $ordem
        ]);

        return view('produtos_listar', 
            ['produtos' => $produtos, 'pesquisa' => $pesquisa, 'ordem' => $ordem]);
    }

    function novo(){
        $categorias = Categoria::all();

        return view('produtos_novo', 
            [
                'categorias' => $categorias
            ]);
    }

    function salvar(ProdutosRequest $req, $id=null){
        if ($id) {
            $p = Produto::findOrFail($id);
            $operacao = "alterado";
        } else {
            $p = new Produto();
            $operacao = "inserido";
        }
        $p->nome = $req->nome;
        $p->valor = $req->valor;
        $p->estoque = $req->estoque;
        $p->categoria_id = $req->categoria_id;
        $p->save();

        if ($req->hasFile('imagem')){
            $imagem = $req->file('imagem');
            $nome_arquivo = "{$p->nome} {$p->id}";
            $nome_arquivo = Str::of($nome_arquivo)->slug('-');
            $nome_arquivo = $nome_arquivo . "." . $imagem->extension();

            $nome_arquivo = $imagem->storeAs('produtos', $nome_arquivo, 'public');
            $p->url = "/upload/$nome_arquivo";
            $p->save();
        }       

        session()->flash("mensagem", "O produto {$p->nome} foi {$operacao} com sucesso.");

        return redirect('/produtos');
    }

    function edit($id){
        $p = Produto::findOrFail($id);
        $categorias = Categoria::all();

        return view('produtos_edit', 
            [
                'p' => $p, 
                'categorias' => $categorias
            ]);
    }

    function delete($id){
        Produto::findOrFail($id)->delete();

        return redirect('/produtos');
    }
}
