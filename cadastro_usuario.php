<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Usuário</title>
    <link href="/css/bootstrap.css" rel="stylesheet">
    <link href="/css/all.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <input type="search" class="form-control w-50" id="pesquisa" placeholder="Pesquisar usuário...">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#cadastrousuario">
                <i class="fa-solid fa-user-plus"></i> Novo Usuário
            </button>
        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome Completo</th>
                    <th>CPF</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody id="resultado">
                <?php
                include_once("conexao.php");

                $sql = "SELECT * FROM usuario ORDER BY id DESC";
                $resultado = $conn->query($sql);

                if ($resultado && $resultado->num_rows > 0) {
                    while ($linha = $resultado->fetch_assoc()) {
                        echo "<tr>
                                <td>{$linha['id']}</td>
                                <td>{$linha['nome_completo']}</td>
                                <td>{$linha['cpf']}</td>
                                <td>{$linha['email']}</td>
                                <td>
                                    <button class='btn btn-warning btn-sm'>Editar</button>
                                    <button class='btn btn-danger btn-sm'>Excluir</button>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>Nenhum usuário cadastrado</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Cadastro -->
    <form method="post" action="salvar_usuario.php">
        <div class="modal fade" id="cadastrousuario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Cadastro de Usuário</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nome_completo" name="nome_completo" placeholder="Nome completo" required>
                            <label for="nome_completo">Nome Completo</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="cpf" name="cpf" placeholder="CPF" required>
                            <label for="cpf">CPF</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="E-mail" required>
                            <label for="email">E-mail</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="senha" name="senha" placeholder="Senha" required>
                            <label for="senha">Senha</label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Salvar</button>
                    </div>

                </div>
            </div>
        </div>
    </form>

    <!-- JS -->
    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/fontawesome.js"></script>

    <!-- AJAX para pesquisa -->
    <script>
        document.getElementById("pesquisa").addEventListener("keyup", function () {
            var valor = this.value;

            fetch("buscar_usuario.php?pesquisa=" + encodeURIComponent(valor))
                .then(response => response.text())
                .then(data => {
                    document.getElementById("resultado").innerHTML = data;
                });
        });
    </script>
</body>
</html>
