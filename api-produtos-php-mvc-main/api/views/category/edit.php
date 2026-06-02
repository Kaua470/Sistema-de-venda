<?php require_once 'api/views/layout/header.php'; ?>
<h1>Editar Categoria</h1>

<form method="POST">

    <input
        type="text"
        name="nome"
        value="<?= $category['nome'] ?>"
    >

    <button type="submit">
        Salvar
    </button>

</form>
<?php require_once 'api/views/layout/footer.php'; ?>