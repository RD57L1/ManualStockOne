@extends('layouts.app')

@section('title', '4.1 Fila de Produção - Manual StockOne')
@section('page-title', '4.1 Gerenciando a Fila de Produção')

@push('styles')
    <style>
        .breadcrumb-custom {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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

        .warning-box {
            background: #ffe5e5;
            border-left: 4px solid #dc3545;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .warning-box i {
            color: #dc3545;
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

        /* (Estilos omitidos do exemplo anterior para brevidade, mas devem ser incluídos) */
        /* ... .alert-card, .feature-grid, .feature-card ... */
    </style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">
        <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Início</a>
        <span class="mx-2">/</span>
        <span>Guia para a Cozinha</span>
        <span class="mx-2">/</span>
        <strong>4.1 Fila de Produção</strong>
        </div>

    {{-- Conteúdo Principal --}}
    <div class="content-card">
        <h2>
            <i class="bi bi-card-checklist"></i>
            4.1 Gerenciando a Fila de Produção
            <span class="reference-tag">CU07</span>
            </h2>

        <div class="intro-text">
            <strong><i class="bi bi-display"></i> Tela Principal da Cozinha</strong><br>
            Esta seção é focada na operação diária. A Fila de Produção é a tela principal
            da cozinha, mostrando todos os pedidos que precisam ser preparados.
            </div>

        <p>
            Siga estes passos para gerenciar os pedidos à medida que eles chegam:
            </p>

        <div class="step-box" style="background: #f5f8ff; border-color: #0d6efd;">
            <h4 style="color: #0d6efd;">Passo a Passo da Produção</h4>
            <ol class="step-list">
                <li style="--step-bg: linear-gradient(135deg, #0d6efd, #4c8cff);">
                    Acesse a tela <strong>"Fila de Produção"</strong> no seu tablet ou monitor.
                    </li>
                <li style="--step-bg: linear-gradient(135deg, #0d6efd, #4c8cff);">
                    <strong>Recebendo Pedidos:</strong> Quando um novo pedido (do iFood ou do site)
                    é confirmado, ele aparece automaticamente no topo da fila.
                    </li>
                <li style="--step-bg: linear-gradient(135deg, #0d6efd, #4c8cff);">
                    <strong>Detalhes do Pedido:</strong> Cada "card" de pedido mostrará:
                    <ul class="mt-2">
                        <li>O número do pedido.</li>
                        <li>Os itens a serem preparados (ex: "1x Pizza de Muçarela", "2x
                            Coca-Cola").</li>
                        <li>O tempo de espera.</li>
                        </ul>
                    </li>
                <li style="--step-bg: linear-gradient(135deg, #0d6efd, #4c8cff);">
                    <strong>Preparando o Pedido:</strong> A equipe prepara todos os itens do card.
                    </li>
                <li style="--step-bg: linear-gradient(135deg, #0d6efd, #4c8cff);">
                    <strong>Finalizando o Pedido:</strong> Assim que o pedido estiver pronto para ser
                    entregue, clique no botão <strong>"Marcar como Pronto"</strong>.
                    </li>
                <li style="--step-bg: linear-gradient(135deg, #0d6efd, #4c8cff);">
                    O pedido sairá da fila de preparo e seguirá para a área de despacho/entrega.
                    </li>
                </ol>
            </div>

        <div class="alert-info-box">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>Referência Cruzada:</strong> Esta funcionalidade está diretamente ligada à
                    "Baixa Automática de Estoque" (RF-002) e à "Integração com iFood" (RF-003).
                    Cada pedido marcado como pronto já teve seus ingredientes deduzidos do estoque.
                    </div>
                </div>
            </div>

        </div>
@endsection
