<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Usuário</title>
    <!-- Links boostrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>

    <link rel="stylesheet" href="css/style.css">
</head>
<body class="container-formulario col-6 col-md-3 container">
        <h1 class="mt-5">Cadastro</h1>
        <form action="" method="post" class="pb-5">
            <div class="mb-3 mt-5">
                <label for="" class="form-label ">Nome:</label>
                <input type="text" name="nome" id="" class="form-control">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Descrição:</label>
                <textarea name="descricao" class="form-control" id=""></textarea>
            </div>
        <button type="submit" class="btn btn-primary">Cadastrar</button>
        </form>
        <h2>Serviços</h2>
            
</body>
</html>

<?php 
    if($_POST['nome']){
        echo ucwords(trim($_POST['nome'])). "<br>";
    }
    if($_POST['descricao']){
        echo strtolower(str_replace(" ", "-", trim($_POST['descricao']))). "<br> <br>";
    }
?>