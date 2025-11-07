@extends('layouts.app')

@section('title', '3.2 Fichas Técnicas - Manual StockOne')
@section('page-title', '3.2 Criando Fichas Técnicas')

@push('styles')
<style>
    /* Importando todos os estilos do seu exemplo 'insumos.blade.php' */
    .breadcrumb-custom {
        background: white;
        padding: 15px 25px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .breadcrumb-custom a { color: #e90d1f; text-decoration: none; }
    .breadcrumb-custom a:hover { text-decoration: underline; }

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
    .content-card h2 i { color: #e90d1f; }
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
    .field-description strong { color: #e90d1f; }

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
    .example-box p { margin-bottom: 5px; }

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
</style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">
        <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Início</a>
        <span class="mx-2">/</span>
        <span>Guia para Gestores</span>
        <span class="mx-2">/</span>
        <strong>3.2 Fichas Técnicas</strong>
    </div>

    {{-- Conteúdo Principal --}}
    <div class="content-card">
        <h2>
            <i class="bi bi-book-fill"></i> 
            3.2 Criando Fichas Técnicas (Receitas)
            <span class="reference-tag">RF-001</span>
        </h2>

        <div class="intro-text">
            <strong><i class="bi bi-lightbulb-fill"></i> O que é uma Ficha Técnica?</strong><br>
            A "Ficha Técnica" é a <strong>receita digital</strong> do seu prato. É aqui que você diz ao 
            StockOne exatamente quais insumos (e quais quantidades) são usados para fazer 
            cada item do seu cardápio.
        </div>

        <p>
            Esta é a funcionalidade central do sistema. Sem ela, o StockOne não consegue 
            dar baixa automática dos insumos quando uma venda acontece.
        </p>

        <h3><i class="bi bi-plus-circle"></i> Como Criar uma Ficha Técnica</h3>

        <div class="step-box">
            <h4>Passo a Passo:</h4>
            <ol class="step-list">
                <li>
                    No menu lateral, vá para <strong>Cardápio > Fichas Técnicas</strong>
                </li>
                <li>
                    Clique no botão <strong>"Nova Ficha Técnica"</strong>
                </li>
                <li>
                    No formulário, selecione o <strong>Item do Cardápio</strong>
                    <div class="field-description">
                        <strong>Item do Cardápio:</strong> O prato que você vende ao cliente.<br>
                        <em>Exemplo: "Pizza de Muçarela"</em>
                    </div>
                </li>
                <li>
                    Na seção "Insumos da Receita", comece a adicionar os ingredientes um por um:
                    <div class="field-description">
                        <strong>Insumo:</strong> "Massa de Pizza", <strong>Quantidade:</strong> "1", <strong>Unidade:</strong> "Unidade"
                    </div>
                    <div class="field-description">
                        <strong>Insumo:</strong> "Molho de Tomate", <strong>Quantidade:</strong> "0.1", <strong>Unidade:</strong> "KG" (para 100g)
                    </div>
                    <div class="field-description">
                        <strong>Insumo:</strong> "Queijo Muçarela", <strong>Quantidade:</strong> "0.2", <strong>Unidade:</strong> "KG" (para 200g)
                    </div>
                </li>
                <li>
                    Após adicionar todos os ingredientes, clique em <strong>"Salvar"</strong>
                </li>
            </ol>
        </div>

        <h3><i class="bi bi-robot"></i> A Mágica da Baixa Automática</h3>
        
        <p>
            Uma vez que a Ficha Técnica está salva, o processo é 100% automático.
        </p>

        <div class="alert-info-box">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Automação (RF-002):</strong><br>
            A partir de agora, toda vez que uma <strong>"Pizza de Muçarela"</strong> for vendida 
            (seja no iFood ou no seu site), o sistema dará baixa automática de 1 unidade de massa, 
            100g de molho e 200g de queijo do seu estoque.
        </div>
        
        <div class="example-box">
            <h5><i class="bi bi-clipboard-data"></i> Fluxo da Venda:</h5>
            <p>1. Pedido Aprovado: "1x Pizza de Muçarela"</p>
            <p>2. StockOne (RF-002): Deduz 0.2 KG de "Queijo Muçarela" do estoque</p>
            <p>3. StockOne (CU07): Envia pedido para a Fila de Produção da Cozinha</p>
        </div>

        <h3><i class="bi bi-arrow-right-circle"></i> Próximo Passo</h3>
        <p>
            Agora que o sistema sabe sua receita, veja como ele usa essa informação 
            para automatizar suas vendas no 
            <a href="{{ route('cardapio.index') }}" style="color: #e90d1f; font-weight: 600;">Cardápio Dinâmico</a>.
        </p>
    </div>
@endsection