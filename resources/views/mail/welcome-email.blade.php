<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de E-mail</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0033cc, #000000);
            color: #fff;
        }

        .container {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }

        .logo {
            font-size: 36px;
            font-weight: bold;
            color: #00ffcc;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        p {
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #00ffcc;
            color: #000;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #00e6b8;
            transform: scale(1.05);
        }

        /* Mobile */
        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }

            .logo {
                font-size: 28px;
            }

            h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">GYMFIT PRO</div>
        <h1>Verifique seu e-mail</h1>

        <p>Olá {{ $cadastro->name }}, Obrigado por se registrar em nossa academia! Para continuar, por favor, clique no
            botão abaixo e
            insira o código que enviamos para o seu e-mail.</p>
        <p> {{$cadastro->codigo}} </p>    
        
            <div class="text-box">
                <a href="{{ route('mail.verifica', ['id' => $cadastro->id]) }}?name={{ $cadastro->name }}&codigo={{ $cadastro->codigo }}"
                    class="btn">
                    Verificar E-mail
                </a>
            </div>
    </div>
</body>

</html>
