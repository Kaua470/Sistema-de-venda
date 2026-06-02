<?php require_once 'api/views/layout/header.php'; ?>
<h1>Editar Cliente</h1>

<form method="POST">

    <input
        type="text"
        name="nome"
        value="<?= $client['nome'] ?>"
    >

    <input
        type="email"
        name="email"
        value="<?= $client['email'] ?>"
    >

    <input
        type="text"
        name="telefone"
        value="<?= $client['telefone'] ?>"
    >

    <button type="submit">
        Salvar
    </button>

</form>
<?php require_once 'api/views/layout/footer.php'; ?>