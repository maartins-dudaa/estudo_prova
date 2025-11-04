<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\GestaoEstoque;
use App\Livewire\Produtos\ProdutoCreate;
use App\Livewire\Produtos\ProdutoEdit;
use App\Livewire\Produtos\ProdutoIndex;
use App\Models\Produto;
use Illuminate\Support\Facades\Route;

Route::get('/produto/create', ProdutoCreate::class)->name('produto.create');
Route::get('/produtos', ProdutoIndex::class)->name('produto.index');
Route::get('produto/{id}/edit', ProdutoEdit::class)->name('produtos.edit');

Route::get('/login', Login::class)->name('login')->middleware('guest');



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
   
});

Route::middleware('auth')->group(function () {
    Route::get('/estoque', GestaoEstoque::class)->name('estoque');
});

