<?php
// Conexión a la base
$conn = new mysqli("localhost", "usuario", "clave", "nombre_base");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consultar solo reportes activos
$sql = "SELECT * FROM pets_reports WHERE status = 'activo' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Animales Perdidos y Encontrados</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <a href="form.php?type=encontrado"><button>ENCONTRÉ UN ANIMAL</button></a>
  <a href="form.php?type=perdido"><button>PERDÍ MI ANIMAL</button></a>
  <button>MAPA</button>
</header>

<div class="container">
  <aside class="filtros">
    <h3>Filtros</h3>
    <label><input type="checkbox" class="filtro" value="perro"> Perro</label>
    <label><input type="checkbox" class="filtro" value="gato"> Gato</label>
    <label><input type="checkbox" class="filtro" value="otro"> Otro</label>
    <hr>
    <label><input type="checkbox" class="zona" value="Rosario"> Rosario</label>
    <label><input type="checkbox" class="zona" value="Córdoba"> Córdoba</label>
    <label><input type="checkbox" class="zona" value="Buenos Aires"> Buenos Aires</label>
  </aside>

  <section class="cards" id="cards">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="card" data-tipo="<?= $row['animal'] ?>" data-zona="<?= $row['location'] ?>">
        <img src="<?= htmlspecialchars($row['photo_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        <h4><?= htmlspecialchars($row['name'] ?? 'Sin nombre') ?></h4>
        <p><b>Tipo reporte:</b> <?= $row['type'] ?></p>
        <p><b>Animal:</b> <?= $row['animal'] ?></p>
        <p><b>Zona:</b> <?= $row['location'] ?></p>
        <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
        <p><b>Contacto:</b> <?= $row['contact_name'] ?> (<?= $row['contact_phone'] ?>)</p>
      </div>
    <?php endwhile; ?>
  </section>
</div>

<script src="filters.js"></script>
</body>
</html>