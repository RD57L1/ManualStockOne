<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo!</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background-image: url("{{ asset('img/fundo.svg') }}");
            background-size: cover;
            background-position: top center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Overlay escuro para melhor contraste */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.32), rgba(0, 0, 0, 0.34));
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
            text-align: center;
            background: rgba(38, 38, 38, 0.56);
            padding: 40px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(61, 12, 12, 0.98);
            max-width: 600px;
            width: 90%;
            animation: fadeInUp 0.8s ease-out;
            backdrop-filter: blur(10px);
            margin-top: 320px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo ou ícone opcional */
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #da0000ff, #000000ff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            box-shadow: 0 10px 30px rgba(233, 13, 31, 0.3);
            . overflow: hidden object-fit: cover
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        h1 {
            font-size: 2.8rem;
            margin-bottom: 0.5em;
            color: #8e8e8eff;
            font-weight: 700;
            letter-spacing: -1px;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 2em;
            color: #8e8e8eff;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 16px 40px;
            font-size: 16px;
            font-weight: 600;
            color: #050505ff;
            background: linear-gradient(135deg, #e90d1f, #ff4d5a);
            border: none;
            border-radius: 50px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(233, 13, 31, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(55deg, transparent, rgba(255, 255, 255, 0.61), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(233, 13, 31, 0.4);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Detalhes decorativos */
        .decorative-line {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #e90d1f, #ff4d5a);
            margin: 0 auto 25px;
            border-radius: 2px;
        }

        /* Responsividade aprimorada */
        @media (max-width: 768px) {
            .container {
                padding: 40px 30px;
            }

            h1 {
                font-size: 2.2rem;
            }

            p {
                font-size: 1rem;
            }

            .logo {
                width: 60px;
                height: 60px;
                font-size: 30px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }

            .btn {
                padding: 14px 30px;
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Ícone/Logo opcional -->
        <div class="logo">
            <img src="{{ asset('img/Logo_StockOne.png') }}" alt="Logo">
        </div>

        <div class="decorative-line"></div>

        <h1>Seja Bem-vindo!</h1>
        <p>Seu guia completo para otimizar a gestão do seu restaurante.<br>Prepare-se para uma experiência incrível.</p>

        <a href="{{ route('home') }}" class="btn">
            Ir para a Página Principal
        </a>
    </div>

</body>

</html>
