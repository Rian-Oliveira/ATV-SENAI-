<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Alunos</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #ddd; }
    </style>
</head>
<body>
    <h2>Relatório de Alunos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Data Nascimento</th>
                <th>Peso</th>
                <th>Altura</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alunos as $aluno)
                <tr>
                    <td>{{ $aluno['id'] }}</td>
                    <td>{{ $aluno['name'] }}</td>
                    <td>{{ $aluno['cpf'] }}</td>
                    <td>{{ $aluno['data_nascimento'] }}</td>
                    <td>{{ $aluno['peso'] }}</td>
                    <td>{{ $aluno['altura'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
