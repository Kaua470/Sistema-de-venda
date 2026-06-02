<?php require_once 'api/views/layout/header.php'; ?>
<main>
  <div class="container">

    <h2>Categorias</h2>

    <table class="table">

      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th colspan="2">Ações</th>
      </tr>

      <?php foreach($data['categories'] as $category){ ?>

      <tr>
        <td><?= $category['id'] ?></td>
        <td><?= $category['nome'] ?></td>

        <td>
          <a href="<?= BASE_URL ?>/category/edit/<?= $category['id'] ?>">
            Editar
          </a>
        </td>

        <td>
          <a href="<?= BASE_URL ?>/category/delete/<?= $category['id'] ?>">
            Excluir
          </a>
        </td>

      </tr>

      <?php } ?>

    </table>

  </div>
</main>
<?php require_once 'api/views/layout/footer.php'; ?>