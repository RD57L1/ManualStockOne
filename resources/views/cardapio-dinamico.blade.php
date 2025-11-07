@extends('layouts.app')

@section('title', '3.3 Cardápio Dinâmico - Manual StockOne')
@section('page-title', '3.3 O Cardápio Dinâmico')

@push('styles')
<style>
    /* === BASE & LAYOUT === */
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
        line-height: 1.8;
        margin-bottom: 0;
    }
    .content-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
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

    /* === TYPOGRAPHY & HEADINGS === */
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

    /* === CARDS & GRIDS (Section/Feature) === */
    .section-grid, .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .section-card, .feature-card {
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        padding: 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
        text-align: center;
    }
    .section-card {
        padding: 30px; /* Specific override for section-card */
        text-align: left;
    }
    .section-card:hover, .feature-card:hover {
        border-color: #e90d1f;
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(233, 13, 31, 0.15);
    }
    .section-card-icon, .feature-icon {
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
    .feature-icon {
         margin: 0 auto 15px;
    }
    .section-card h4, .feature-card h5 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #1a1a1a;
    }
    .feature-card h5 { font-size: 18px; }
    .section-card p, .feature-card p {
        margin: 0;
        color: #6c757d;
        font-size: 14px;
    }

    /* === LISTS (Info/Step) === */
    .info-list, .step-list {
        list-style: none;
        padding-left: 0;
    }
    .info-list li {
        padding: 12px 0 12px 30px;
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
    .step-list {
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

    /* === BOXES (Highlight, Alert, Warning, Example, Step) === */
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

    /* === FAQ & TAGS === */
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
    .reference-tag, .badge-tag {
        display: inline-block;
        background: #e90d1f;
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }

    /* === MISC === */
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
</style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">
        <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Início</a>
        <span class="mx-2">/</span>
        <span>Guia para Gestores</span>
        <span class="mx-2">/</span>
        <strong>3.3 Cardápio Dinâmico</strong>
    </div>

    {{-- Conteúdo Principal --}}
    <div class="content-card">
        <h2>
            <i class="bi bi-menu-button-wide-fill"></i>
            3.3 O Cardápio Dinâmico
            <span class="reference-tag">RF-003</span>
        </h2>

        <div class="intro-text">
            <strong><i class="bi bi-robot"></i> A Principal Automação do StockOne</strong><br>
            Esta é a principal automação do StockOne. Você não precisa pausar itens 
            manualmente no iFood.
        </div>

        <p>
            O sistema monitora continuamente seu estoque. Com base no que você tem, 
            ele toma decisões automáticas para evitar vendas indevidas.
        </p>

        <h3><i class="bi bi-gear-fill"></i> Como Funciona a Automação</h3>

        <div class="feature-grid">
            <div class="feature-card" style="border-color: #dc3545;">
                <div class="feature-icon" style="background: linear-gradient(135deg, #dc3545, #ff7b88);">
                    <i class="bi bi-slash-circle-fill"></i>
                </div>
                <h5>1. Se um ingrediente ACABAR</h5>
                <p>
                    Se o estoque de "Queijo Muçarela" chegar a zero, o sistema irá pausar 
                    <strong>automaticamente</strong> a "Pizza de Muçarela" no seu cardápio do iFood.
                </p>
            </div>

            <div class="feature-card" style="border-color: #28a745;">
                <div class="feature-icon" style="background: linear-gradient(135deg, #28a745, #54dd73);">
                    <i class="bi bi-arrow-clockwise"></i>
                </div>
                <h5>2. Quando o ingrediente VOLTAR</h5>
                <p>
                    Assim que você atualizar o estoque (ex: registrou a entrada de mais queijo), 
                    o sistema irá <strong>reativar</strong> o item no iFood automaticamente.
                </p>
            </div>
        </div>

        <div class="alert-info-box mt-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Regra de Negócio (RN-001):</strong><br>
                    A pausa é automática e baseada na disponibilidade de CADA ingrediente 
                    da Ficha Técnica.
                </div>
            </div>
        </div>

        <h3><i class="bi bi-arrow-right-circle"></i> Próximo Passo</h3>

        <p>
            Agora que você entende como o cardápio é automatizado, o próximo passo é 
            aprender sobre os <a href="{{ route('alertas.index') }}" style="color: #e90d1f; font-weight: 600;">Alertas e Sugestões de Compra</a>.
        </p>

    </div>
@endsection