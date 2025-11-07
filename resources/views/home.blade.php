@extends('layouts.app')

@section('title', 'Manual StockOne - Início')
@section('page-title', 'Manual do Usuário: StockOne')

@push('styles')
    <style>
        .intro-section {
            background: linear-gradient(135deg, #e90d1f, #ff4d5a);
            color: white;
            padding: 50px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(233, 13, 31, 0.3);
        }

        .intro-section h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .intro-section p {
            font-size: 18px;
            margin-bottom: 0;
            line-height: 1.8;
        }

        .content-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .content-card h2 {
            color: #1a1a1a;
            font-size: 28px;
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
            font-size: 22px;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .content-card p {
            color: #555;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .highlight-box {
            background: #fff5f5;
            border-left: 4px solid #e90d1f;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .highlight-box strong {
            color: #e90d1f;
            font-size: 18px;
        }

        .info-list {
            list-style: none;
            padding-left: 0;
        }

        .info-list li {
            padding: 12px 0;
            padding-left: 30px;
            position: relative;
            color: #555;
            font-size: 16px;
            line-height: 1.6;
        }

        .info-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
            font-size: 20px;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .section-card {
            background: white;
            border: 2px solid #e9ecef;
            padding: 30px;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .section-card:hover {
            border-color: #e90d1f;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(233, 13, 31, 0.15);
        }

        .section-card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e90d1f, #ff4d5a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: white;
            margin-bottom: 20px;
        }

        .section-card h4 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .section-card p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }

        .badge-tag {
            display: inline-block;
            background: #e90d1f;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 10px;
        }
    </style>
@endpush

@section('content')
    {{-- Introdução --}}
    <div class="intro-section">
        <h1><i class="bi bi-book"></i> Manual do Usuário: StockOne</h1>
        <p>
            Bem-vindo à documentação completa do StockOne! Este manual foi criado para ajudá-lo a
            compreender todas as funcionalidades do sistema e como utilizá-las no dia a dia do seu restaurante.
        </p>
    </div>

    {{-- O que é o StockOne? --}}
    <div class="content-card">
        <h2><i class="bi bi-info-circle-fill"></i> 1. O que é o StockOne?</h2>

        <p>
            O <strong>StockOne</strong> é uma plataforma de automação inteligente projetada especialmente para
            restaurantes que utilizam delivery. O sistema integra sua gestão de estoque com as plataformas de
            venda (como o iFood) em tempo real.
        </p>

        <div class="highlight-box">
            <strong>Problemas que o StockOne resolve:</strong>
            <ul class="info-list">
                <li>Vender produtos que estão sem ingredientes</li>
                <li>Desperdiçar insumos por falta de controle</li>
                <li>Desorganização no fluxo da cozinha</li>
                <li>Reclamações de clientes por pedidos cancelados</li>
            </ul>
        </div>

        <h3><i class="bi bi-people"></i> Para quem é este manual?</h3>
        <p>Este manual serve a dois públicos principais do sistema:</p>

        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="highlight-box">
                    <h4><i class="bi bi-person-badge"></i> Gestores/Proprietários</h4>
                    <p>Responsáveis pela configuração do sistema, cadastro de insumos, receitas e análise de dados.</p>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="highlight-box">
                    <h4><i class="bi bi-person-workspace"></i> Equipe da Cozinha</h4>
                    <p>Focados em preparar os pedidos que chegam pela fila de produção.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Primeiros Passos --}}
    <div class="content-card">
        <h2><i class="bi bi-flag-fill"></i> 2. Primeiros Passos</h2>

        <h3>Acessando o Sistema</h3>
        <p>
            Para começar, você acessará o endereço do seu sistema StockOne e utilizará o usuário e senha
            fornecidos. Após o login, você será direcionado ao <strong>Dashboard Principal</strong>.
        </p>

        <h3>O Dashboard - Sua Central de Controle</h3>
        <p>O Dashboard é a primeira tela que você verá. Nele você encontrará:</p>
        <ul class="info-list">
            <li><strong>Resumo dos pedidos do dia:</strong> Total de pedidos recebidos</li>
            <li><strong>Alertas de Estoque Baixo (RF-005):</strong> Insumos que precisam ser repostos</li>
            <li><strong>Atalho para Fila de Produção:</strong> Acesso rápido aos pedidos em preparo</li>
        </ul>
    </div>

    {{-- Seções do Manual --}}
    <div class="content-card">
        <h2><i class="bi bi-collection"></i> Navegue pelo Manual</h2>
        <p>Escolha a seção que deseja aprender:</p>

        <div class="section-grid">
            <a href="{{ route('insumos.index') }}" class="section-card">
                <div class="section-card-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h4>Gerenciando Insumos</h4>
                <p>Aprenda a cadastrar e controlar os ingredientes do seu restaurante</p>
                <span class="badge-tag">ITEM 3.1 | RF-001</span>
            </a>

            <a href="{{ route('fichas.index') }}" class="section-card">
                <div class="section-card-icon">
                    <i class="bi bi-book"></i>
                </div>
                <h4>Fichas Técnicas</h4>
                <p>Crie receitas e defina os ingredientes de cada prato</p>
                <span class="badge-tag">ITEM 3.2 | RF-001</span>
            </a>


            <a href="{{ route('cardapio.index') }}" class="section-card">
                <div class="section-card-icon">
                    <i class="bi bi-menu-button-wide"></i>
                </div>
                <h4>Cardápio Dinâmico</h4>
                <p>Entenda como funciona a pausa automática de itens</p>
                <span class="badge-tag">ITEM 3.3 | RF-003</span>
            </a>

            <a href="{{ route('alertas.index') }}" class="section-card">
                <div class="section-card-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h4>Alertas de Estoque</h4>
                <p>Configure e monitore os alertas de estoque baixo</p>
                <span class="badge-tag">ITEM 3.4 | RF-004</span>
            </a>

            <a href="{{ route('fila.index') }}" class="section-card">
                <div class="section-card-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h4>Fila de Produção</h4>
                <p>Gerencie os pedidos em tempo real na cozinha</p>
                <span class="badge-tag">ITEM 4.1 | CU07</span>
            </a>

            <a href="{{ route('faq.index') }}" class="section-card">
                <div class="section-card-icon">
                    <i class="bi bi-question-circle"></i>
                </div>
                <h4>Perguntas Frequentes</h4>
                <p>Dúvidas comuns e suas respostas</p>
                <span class="badge-tag">ITEM 5 | FAQ</span>
            </a>
        </div>
    </div>
@endsection
