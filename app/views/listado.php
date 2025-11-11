<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Usuarios</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }

    .btn-nuevo {
      background-color: #0d6efd;
      color: white;
      border-radius: 5px;
      padding: 6px 14px;
      text-decoration: none;
      font-size: 15px;
    }

    .btn-nuevo:hover {
      background-color: #0b5ed7;
      color: white;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      background-color: white;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th {
      background-color: #e9ecef;
      text-align: center;
    }

    td {
      text-align: center;
    }

    .acciones a {
      text-decoration: none;
      margin: 0 4px;
    }

    .acciones a:hover {
      text-decoration: underline;
    }

    .contenedor-titulo {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="container mt-4">
    <div class="contenedor-titulo">
      <a href="nuevo.php" class="btn-nuevo">Nuevo +</a>
      <h3 class="m-0 text-center w-100">Listado de Usuarios</h3>
      <div style="width: 75px;"></div> <!-- espacio invisible para mantener centrado -->
    </div>

    <table>
      <thead>
        <tr>
          <th>Id</th>
          <th>Name</th>
          <th>LastName</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)) : ?>
          <?php foreach ($users as $user) : ?>
            <tr>
              <td><?= htmlspecialchars($user['id']) ?></td>
              <td><?= htmlspecialchars($user['name']) ?></td>
              <td><?= htmlspecialchars($user['lastname']) ?></td>
              <td class="acciones">
                <a href="editar.php?id=<?= $user['id'] ?>" class="text-primary">Editar</a> |
                <a href="eliminar.php?id=<?= $user['id'] ?>" class="text-danger">Eliminar</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="4" class="text-muted">No hay usuarios registrados</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Bootstrap JS -->
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
