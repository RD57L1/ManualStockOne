@extends('layouts.app')

@section('title', '5. Perguntas Frequentes (FAQ) - Manual StockOne')
@section('page-title', '5. Perguntas Frequentes (FAQ)')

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

        /* Estilos de FAQ */
        .faq-item {
            margin-bottom: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }

        .faq-question {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 15px;
        }

        .faq-answer {
            background: #f8f9fa;
            border-left: 4px solid #e90d1f;
            padding: 20px;
            border-radius: 8px;
        }

        .faq-answer p {
            margin-bottom: 0;
            font-size: 16px;
            line-height: 1.7;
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

        .reference-tag-sm {
            background: #6c757d;
            font-size: 11px;
            padding: 3px 8px;
            margin: 0 2px;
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

        .warning-box p {
            margin-bottom: 0;
            font-weight: 500;
        }

        /* (Todos os outros estilos do exemplo anterior devem ser incluídos aqui) */
        /* ... .intro-text, .step-box, .step-list, etc ... */
    </style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">
        <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Início</a>
        <span class="mx-2">/</span>
        <span>Outros</span>
        <span class="mx-2">/</span>
        <strong>5. Perguntas Frequentes</strong>
        </div>

    {{-- Conteúdo Principal --}}
    <div class="content-card">
        <h2>
            <i class="bi bi-question-circle-fill"></i>
            5. Perguntas Frequentes (FAQ)
            </h2>
        <p>Respostas rápidas para as dúvidas mais comuns sobre o funcionamento do StockOne.</p>

        {{-- FAQ Item 1 --}}
        <div class="faq-item">
            <h4 class="faq-question">
                <i class="bi bi-robot" style="color: #e90d1f; margin-right: 8px;"></i>
                O que acontece exatamente quando um pedido do iFood é aprovado?
                </h4>
            <div class="faq-answer">
                <p>
                    <strong>R:</strong> No mesmo instante, o StockOne recebe esse pedido e realiza
                    duas ações automaticamente:
                    </p>
                <ul class="mt-3" style="color: #555;">
                    <li>
                        <strong>Dá baixa</strong> em todos os ingredientes da Ficha Técnica
                        <span class="reference-tag reference-tag-sm">RF-002</span>
                        </li>
                    <li>
                        <strong>Envia o pedido</strong> para a Fila de Produção da Cozinha
                        <span class="reference-tag reference-tag-sm">CU07</span>
                        </li>
                    </ul>
                </div>
            </div>

        {{-- FAQ Item 2 --}}
        <div class="faq-item">
            <h4 class="faq-question">
                <i class="bi bi-slash-circle" style="color: #e90d1f; margin-right: 8px;"></i>
                O que acontece se um ingrediente acabar? Eu perco a venda?
                </h4>
            <div class="faq-answer">
                <p>
                    <strong>R:</strong> Você <strong>não</strong> perde a venda, pois a venda nem
                    chegará a acontecer.
                    </p>
                <p class="mt-2">
                    O sistema pausa o item no iFood <strong>antes</strong> que um cliente possa
                    comprá-lo, evitando reclamações e cancelamentos.
                    <span class="reference-tag reference-tag-sm">RN-001</span>
                    </p>
                </div>
            </div>

        {{-- FAQ Item 3 --}}
        <div class="faq-item">
            <h4 class="faq-question">
                <i class="bi bi-box-arrow-in-down" style="color: #e90d1f; margin-right: 8px;"></i>
                Preciso cadastrar a entrada de insumos toda vez que faço compras?
                </h4>
            <div class="faq-answer">
                <p>
                    <strong>R: Sim.</strong> Para que o sistema funcione, ele precisa saber o seu
                    estoque real.
                    </p>
                </div>
            <div class="warning-box mt-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <p>
                            Manter o cadastro de entradas atualizado é a tarefa mais importante
                            do Gestor.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
@endsection
