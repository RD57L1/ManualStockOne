{{-- resources/views/insumos.blade.php --}}
@extends('layouts.app')

@section('title', '3.1 Gerenciando Insumos - Manual StockOne')
@section('page-title', '3.1 Gerenciando Insumos')

@push('styles')
<style>
    .breadcrumb-custom {
        background: white;
        padding: 15px 25px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .breadcrumb-custom a {
        color: #e90d1f;
        text-decoration: none;
    }

    .breadcrumb-custom a:hover {
        text-decoration: underline;
    }

    .content-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }

    .content-card h2 {
        color: #1a1a1a;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .content-card h2 i {
        color: #e90d1f;
    }

    .content-card h3 {
        color: #2d2d2d;
        font-size: 24px;
        font-weight: 600;
        margin-top: 35px;
        margin-bottom: 15px;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }

    .content-card p {
        color: #555;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .intro-text {
        font-size: 18px;
        color: #1a1a1a;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border-left: 4px solid #e90d1f;
    }

    .step-box {
        background: #fff5f5;
        border: 2px solid #e90d1f;
        border-radius: 12px;
        padding: 25px;
        margin: 20px 0;
    }

    .step-box h4 {
        color: #e90d1f;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .step-list {
        list-style: none;
        padding-left: 0;
        counter-reset: step-counter;
    }

    .step-list li {
        padding: 15px 0 15px 45px;
        position: relative;
        color: #555;
        font-size: 16px;
        line-height: 1.7;
        counter-increment: step-counter;
    }

    .step-list li:before {
        content: counter(step-counter);
        position: absolute;
        left: 0;
        top: 12px;
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #e90d1f, #ff4d5a);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }

    .field-description {
        background: #f8f9fa;
        padding: 12px 15px;
        border-radius: 8px;
        margin: 8px 0;
        font-size: 15px;
    }

    .field-description strong {
        color: #e90d1f;
    }

    .example-box {
        background: #e7f3ff;
        border-left: 4px solid #0d6efd;
        padding: 20px;
        border-radius: 8px;
        margin: 20px 0;
    }

    .example-box h5 {
        color: #0d6efd;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .example-box p {
        margin-bottom: 5px;
    }

    .alert-info-box {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 20px;
        border-radius: 8px;
        margin: 20px 0;
    }

    .alert-info-box i {
        color: #ffc107;
        font-size: 24px;
        margin-right: 10px;
    }

    .reference-tag {
        display: inline-block;
        background: #e90d1f;
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }

    .illustration-img {
        width: 100%;
        max-width: 600px;
        margin: 20px auto;
        display: block;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">
        <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Início</a>
        <span class="mx-2">/</span>
        <span>Guia para Gestores</span>
        <span class="mx-2">/</span>
        <strong>3.1 Gerenciando Insumos</strong>
    </div>

    {{-- Conteúdo Principal --}}
    <div class="content-card">
        <h2>
            <i class="bi bi-box-seam-fill"></i> 
            3.1 Gerenciando Insumos
            <span class="reference-tag">RF-001</span>
        </h2>

        <div class="intro-text">
            <strong><i class="bi bi-lightbulb-fill"></i> Por que isso é importante?</strong><br>
            Para o sistema funcionar corretamente, ele precisa saber quais ingredientes você usa no seu restaurante. 
            Os insumos são a base de tudo no StockOne!
        </div>

        <p>
            Os <strong>insumos</strong> são todos os ingredientes que você utiliza para preparar os pratos do seu cardápio. 
            Exemplos: farinha de trigo, tomate, queijo muçarela, molho de tomate, massa de pizza, etc.
        </p>

        <p>
            Cada insumo cadastrado terá informações sobre sua unidade de medida (KG, Litro, Unidade), 
            quantidade atual em estoque e o ponto de alerta (estoque mínimo).
        </p>

        <h3><i class="bi bi-plus-circle"></i> Como Cadastrar um Novo Insumo</h3>

        <div class="step-box">
            <h4>Passo a Passo:</h4>
            <ol class="step-list">
                <li>
                    No menu lateral do sistema, vá para <strong>Estoque > Insumos</strong>
                </li>
                <li>
                    Clique no botão <strong>"Novo Insumo"</strong>
                </li>
                <li>
                    Preencha os campos obrigatórios do formulário:
                    
                    <div class="field-description">
                        <strong>Nome do Insumo:</strong> Digite o nome completo do ingrediente<br>
                        <em>Exemplos: "Farinha de Trigo", "Tomate", "Queijo Muçarela"</em>
                    </div>

                    <div class="field-description">
                        <strong>Unidade de Medida:</strong> Selecione como esse ingrediente é medido<br>
                        <em>Opções: KG (quilograma), G (grama), L (litro), ML (mililitro), Unidade</em>
                    </div>

                    <div class="field-description">
                        <strong>Estoque Atual:</strong> Informe a quantidade que você tem <strong>agora</strong><br>
                        <em>Exemplo: Se você tem 10 quilos de farinha, digite "10"</em>
                    </div>
                </li>
                <li>
                    Clique em <strong>"Salvar"</strong> para finalizar o cadastro
                </li>
            </ol>
        </div>

        <h3><i class="bi bi-bell-fill"></i> Definindo o Estoque Mínimo (Ponto de Alerta)</h3>

        <p>
            O <strong>Estoque Mínimo</strong> é uma funcionalidade muito importante do StockOne. 
            Ele funciona como um "alarme" que avisa quando você está ficando sem um ingrediente.
        </p>

        <div class="step-box">
            <h4>Como configurar:</h4>
            <ol class="step-list">
                <li>
                    Ao cadastrar ou editar um insumo, localize o campo <strong>"Estoque Mínimo"</strong>
                </li>
                <li>
                    Digite a quantidade que você considera como "mínima segura" para ter em estoque
                </li>
                <li>
                    Quando o estoque atingir esse valor (ou ficar abaixo dele), o sistema gerará um alerta no dashboard
                </li>
            </ol>
        </div>

        <div class="example-box">
            <h5><i class="bi bi-lightbulb"></i> Exemplo Prático:</h5>
            <p><strong>Insumo:</strong> Tomate</p>
            <p><strong>Unidade:</strong> KG</p>
            <p><strong>Estoque Mínimo Definido:</strong> 5 KG</p>
            <p><strong>Resultado:</strong> Sempre que você tiver 5 KG ou menos de tomate, o sistema mostrará um alerta vermelho no dashboard avisando que você precisa comprar mais tomate.</p>
        </div>

        <div class="alert-info-box">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Importante - Regra RN-003:</strong><br>
            O alerta de estoque baixo aparecerá automaticamente quando: <strong>Estoque Atual ≤ Estoque Mínimo</strong>
        </div>

        <h3><i class="bi bi-pencil-square"></i> Atualizando o Estoque</h3>

        <p>
            Sempre que você <strong>comprar mais ingredientes</strong> ou <strong>precisar ajustar</strong> o estoque, 
            você deve atualizar a quantidade no sistema:
        </p>

        <ol class="step-list">
            <li>Vá para <strong>Estoque > Insumos</strong></li>
            <li>Localize o insumo na lista</li>
            <li>Clique no botão <strong>"Editar"</strong> (ícone de lápis)</li>
            <li>Atualize o campo <strong>"Estoque Atual"</strong> com a nova quantidade</li>
            <li>Salve as alterações</li>
        </ol>

        <div class="alert-info-box">
            <i class="bi bi-info-circle-fill"></i>
            <strong>Dica do Sistema:</strong><br>
            Manter o cadastro de entradas atualizado é a tarefa mais importante do Gestor! 
            Sem isso, o sistema não consegue controlar o estoque corretamente.
        </div>

        <h3><i class="bi bi-arrow-right-circle"></i> Próximo Passo</h3>

        <p>
            Agora que você já sabe como cadastrar e gerenciar insumos, o próximo passo é aprender sobre 
            <a href="{{ route('fichas.index') }}" style="color: #e90d1f; font-weight: 600;">Fichas Técnicas</a>, 
            onde você vai criar as "receitas" dos seus pratos usando esses insumos.
        </p>
    </div>
@endsection