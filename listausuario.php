<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-3">

    <h2 class="mb-4">📋 Lista de Usuários</h2>

    <!-- Barra de pesquisa -->
    <div class="row mb-3">
        <div class="col-md-3">
            <select id="field" class="form-select">
                <option value="nome">Nome</option>
                <option value="cpf">CPF</option>
                <option value="email">Email</option>
            </select>
        </div>
        <div class="col-md-5">
            <input id="q" class="form-control" placeholder="Digite para pesquisar...">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button id="btn-search" class="btn btn-primary w-50">Buscar</button>
            <button id="btn-clear" class="btn btn-secondary w-50">Limpar</button>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mdCadastroCliente">Novo Usuário</button>
        </div>
    </div>

    <!-- Tabela -->
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Email</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="lista_cliente">
            <tr>
                <td colspan="6">Carregando...</td>
            </tr>
        </tbody>
    </table>

    <!-- Modal de cadastro -->
    <div class="modal fade" id="mdCadastroCliente" tabindex="-1">
        <div class="modal-dialog">
            <form id="form-cadastro" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="mb-3">
                        <label>Nome completo</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>CPF</label>
                        <input type="text" name="cpf" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" name="senha" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" id="btnSalvar" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap + JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/listausuario.js"></script>
</body>

</html>