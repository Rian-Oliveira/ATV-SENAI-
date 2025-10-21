<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de Código</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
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

        .code-inputs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .code-inputs input {
            width: 60px;
            height: 60px;
            font-size: 32px;
            text-align: center;
            border: none;
            border-radius: 10px;
            outline: none;
            background-color: #fff;
            color: #000;
            font-weight: bold;
            transition: 0.3s;
        }

        .code-inputs input:focus {
            transform: scale(1.1);
            box-shadow: 0 0 10px #00ffcc;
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

            .code-inputs input {
                width: 50px;
                height: 50px;
                font-size: 28px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">GYMFIT PRO</div>
        <h1>Digite o Código</h1>
        <p>Insira o código de 4 dígitos enviado para o seu e-mail para concluir a verificação.</p>

        <div class="code-inputs">
            <input type="text" maxlength="1" id="digit1">
            <input type="text" maxlength="1" id="digit2">
            <input type="text" maxlength="1" id="digit3">
            <input type="text" maxlength="1" id="digit4">
        </div>

        <button class="btn" id="confirmBtn">Confirmar Código</button>
    </div>

    <script>
        const codigoCorreto = "{{ $cadastro->codigo }}"; 

        document.getElementById('confirmBtn').addEventListener('click', verificarCodigo);

        function verificarCodigo() {
            const codigoDigitado =
                document.getElementById('digit1').value +
                document.getElementById('digit2').value +
                document.getElementById('digit3').value +
                document.getElementById('digit4').value;

            if (codigoDigitado === codigoCorreto) {
                Swal.fire({
                    icon: 'success',
                    title: 'Código correto!',
                    text: 'Você será redirecionado...',
                    confirmButtonColor: '#f1c40f',
                    timer: 2500,
                    timerProgressBar: true,
                    didClose: () => {
                        window.location.href = "http://127.0.0.1:5500/index.html";
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Código incorreto',
                    text: 'Tente novamente',
                    confirmButtonColor: '#f1c40f'
                });
            }
        }
        const inputs = document.querySelectorAll('.code-inputs input');
        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === "Backspace" && input.value === "" && index > 0) {
                    inputs[index - 1].focus();
                }
            });

        });
    </script>
</body>

</html>
