<?php

use Illuminate\Support\Facades\Route;


// Rota 1: Página de Boas-Vindas
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Rota 2: Página Principal

Route::get('/home', function () {
    return view('home');
})->name('home');

// --- GUIA PARA GESTORES ---

// Rota 3: Insumos (Item 3.1)
Route::get('/insumos', function () {
    return view('insumos'); 
})->name('insumos.index');

// Rota 4: Fichas Técnicas (Item 3.2)
Route::get('/fichas-tecnicas', function () {
    return view('fichas'); 
})->name('fichas.index');

// Rota 5: Cardápio Dinâmico (Item 3.3)
Route::get('/cardapio-dinamico', function () {
    return view('cardapio-dinamico'); 
})->name('cardapio.index');

// Rota 6: Alertas e Sugestões (Item 3.4)
Route::get('/alertas-sugestoes', function () {
    return view('alertas'); 
})->name('alertas.index');


// --- GUIA PARA A COZINHA ---

// Rota 7: Fila de Produção (Item 4.1)
Route::get('/fila-producao', function () {
    return view('fila'); 
})->name('fila.index');


// --- OUTROS ---

// Rota 8: Perguntas Frequentes (Item 5)
Route::get('/faq', function () {
    return view('faq'); 
})->name('faq.index');