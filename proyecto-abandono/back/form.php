<?php
$type = $_GET['type'] ?? 'perdido'; // perdido o encontrado
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= ucfirst($type) ?> un animal</title>
</head>
<body>
  <h2><?= ucfirst($type) ?> un animal</h2>
  <form action="guardar.php" method="POST">
    <input type="hidden" name="type" value="<?= $type ?>">

    <label>Nombre (si lo conocés): <input type="text" name="name"></label><br>
    <label>Animal:
      <select name="animal" required>
        <option value="perro">Perro</option>
        <option value="gato">Gato</option>
        <option value="otro">Otro</option>
      </select>
    </label><br>
    <label>Descripción:<br>
      <textarea name="description"></textarea>
    </label><br>
    <label>Foto (URL): <input type="url" name="photo_url"></label><br>
    <label>Zona: <input type="text" name="location" required></label><br>
    <label>Contacto (nombre): <input type="text" name="contact_name" required></label><br>
    <label>Contacto (teléfono): <input type="text" name="contact_phone" required></label><br>

    <button type="submit">Guardar</button>
  </form>
</body>
</html>
