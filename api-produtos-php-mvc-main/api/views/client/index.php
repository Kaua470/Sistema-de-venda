<?php require_once 'api/views/layout/header.php'; ?>
<main>
  <div class="container">

    <h2>Clientes</h2>

    <table class="table">

      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Telefone</th>
        <th colspan="2">Ações</th>
      </tr>

      <?php foreach($data['clients'] as $client){ ?>

      <tr>

        <td><?= $client['id'] ?></td>
        <td><?= $client['nome'] ?></td>
        <td><?= $client['email'] ?></td>
        <td><?= $client['telefone'] ?></td>

        <td>
          <a href="<?= BASE_URL ?>/client/edit/<?= $client['id'] ?>">
            Editar
          </a>
        </td>

        <td>
          <a href="<?= BASE_URL ?>/client/delete/<?= $client['id'] ?>">
            Excluir
          </a>
        </td>

      </tr>

      <?php } ?>

    </table>

  </div>
</main>
<?php require_once 'api/views/layout/footer.php'; ?>