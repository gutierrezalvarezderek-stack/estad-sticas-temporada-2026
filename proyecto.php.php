<?php
$servidor = "127.0.0.1";
$usuario = "root";
$password = "";
$base_datos = "jugadores";

$conexion = new mysqli($servidor, $usuario, $password, $base_datos);
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$sql_ofensiva = "SELECT * FROM `estadísticas ofensiva`";
$res_ofensiva = $conexion->query($sql_ofensiva);

$sql_defensiva = "SELECT * FROM `estadísticas defensiva`";
$res_defensiva = $conexion->query($sql_defensiva);

$sql_partidos = "SELECT * FROM `calendario y resultados`";
$res_partidos = $conexion->query($sql_partidos);

$sql_roster = "SELECT * FROM `roster`";
$res_roster = $conexion->query($sql_roster);

$sql_staff = "SELECT * FROM `staff entrenadores`";
$res_staff = $conexion->query($sql_staff);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lobos Toluca - Estadísticas y Equipo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; color: #222; }
        h1 { text-align: center; color: #1a237e; }
        h2 { color: #1a237e; margin-top: 30px; border-bottom: 2px solid #1a237e; padding-bottom: 5px; }
        h2.def { color: #b71c1c; border-bottom-color: #b71c1c; }
        .contenedor-tabla { overflow-x: auto; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; text-align: center; }
        th, td { padding: 10px; border: 1px solid #ddd; }
        th { background-color: #1a237e; color: white; }
        .th-defensa { background-color: #b71c1c; }
        .th-partidos { background-color: #2e7d32; }
        .th-staff { background-color: #37474f; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .izq { text-align: left; }
    </style>
</head>
<body>

    <h1>Lobos Toluca - Portal Oficial de Estadísticas</h1>

    <h2>Estadísticas Ofensivas</h2>
    <div class="contenedor-tabla">
        <table>
            <thead>
                <tr>
                    <th>Pases Completos</th>
                    <th>Yardas por Pase</th>
                    <th>Yardas por Carrera</th>
                    <th>TD por Tierra</th>
                    <th>TD por Aire</th>
                    <th>Yardas por Recepción</th>
                    <th>Acarreos</th>
                    <th>Yardas Totales</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res_ofensiva && $res_ofensiva->num_rows > 0) {
                    while ($fila = $res_ofensiva->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $fila['pases completos'] . "</td>";
                        echo "<td>" . $fila['yardas por pase'] . "</td>";
                        echo "<td>" . $fila['yardas por carrera'] . "</td>";
                        echo "<td>" . $fila['td por tierra'] . "</td>";
                        echo "<td>" . $fila['td por aire'] . "</td>";
                        echo "<td>" . $fila['yardas por recepcion'] . "</td>";
                        echo "<td>" . $fila['acarreos'] . "</td>";
                        echo "<td><strong>" . $fila['yardas totales'] . "</strong></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>Sin datos ofensivos registrados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2 class="def">Estadísticas Defensivas</h2>
    <div class="contenedor-tabla">
        <table>
            <thead>
                <tr>
                    <th class="th-defensa">Yardas Perm. Tierra</th>
                    <th class="th-defensa">Intercepciones</th>
                    <th class="th-defensa">Yardas Perm. Pase</th>
                    <th class="th-defensa">Yardas Totales Perm.</th>
                    <th class="th-defensa">1y10 Permitidos</th>
                    <th class="th-defensa">Prom. Yardas Perm./Juego</th>
                    <th class="th-defensa">Sacks / Capturas</th>
                    <th class="th-defensa">Fumbles Recuperados</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res_defensiva && $res_defensiva->num_rows > 0) {
                    while ($fila = $res_defensiva->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $fila['yardas permitidas por tierra'] . "</td>";
                        echo "<td>" . $fila['intercepciones'] . "</td>";
                        echo "<td>" . $fila['yardas permitidas por pase'] . "</td>";
                        echo "<td><strong>" . $fila['yardas totales permitidas'] . "</strong></td>";
                        echo "<td>" . $fila['1y10 permitidos'] . "</td>";
                        echo "<td>" . $fila['promedio yardas permitidas por juego'] . "</td>";
                        echo "<td>" . $fila['sacks/capturas'] . "</td>";
                        echo "<td>" . $fila['fumbles recuperados'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>Sin datos defensivos registrados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2>Resultados de Partidos</h2>
    <div class="contenedor-tabla">
        <table>
            <thead>
                <tr>
                    <th class="th-partidos">Jornada</th>
                    <th class="th-partidos">Rival</th>
                    <th class="th-partidos">Fecha y Hora</th>
                    <th class="th-partidos">Sede</th>
                    <th class="th-partidos">Puntos Equipo</th>
                    <th class="th-partidos">Puntos Rival</th>
                    <th class="th-partidos">Resumen del Juego</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res_partidos && $res_partidos->num_rows > 0) {
                    while ($fila = $res_partidos->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $fila['jornada'] . "</td>";
                        echo "<td class='izq'><strong>" . $fila['rival'] . "</strong></td>";
                        echo "<td>" . $fila['fecha y hora'] . "</td>";
                        echo "<td class='izq'>" . $fila['sede'] . "</td>";
                        echo "<td><strong>" . $fila['puntos del equipo'] . "</strong></td>";
                        echo "<td>" . $fila['puntos del rival'] . "</td>";
                        echo "<td class='izq'>" . $fila['resumen del juego'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Sin partidos registrados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2>Roster del Equipo</h2>
    <div class="contenedor-tabla">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre del Jugador</th>
                    <th>Posición</th>
                    <th>Departamento</th>
                    <th>Año Nac.</th>
                    <th>Peso (kg)</th>
                    <th>Altura (m)</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res_roster && $res_roster->num_rows > 0) {
                    while ($fila = $res_roster->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td><strong>" . $fila['Numero con el que juega'] . "</strong></td>";
                        echo "<td class='izq'>" . $fila['Nombre del jugador'] . "</td>";
                        echo "<td>" . $fila['posición'] . "</td>";
                        echo "<td>" . $fila['departamento'] . "</td>";
                        echo "<td>" . $fila['fecha de nacimiento'] . "</td>";
                        echo "<td>" . $fila['peso'] . "</td>";
                        echo "<td>" . $fila['altura'] . "</td>";
                        echo "<td>" . $fila['estatus'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>Sin jugadores registrados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <h2>Staff de Coacheo</h2>
    <div class="contenedor-tabla">
        <table>
            <thead>
                <tr>
                    <th class="th-staff">Nombre</th>
                    <th class="th-staff">Rol</th>
                    <th class="th-staff">Departamento</th>
                    <th class="th-staff">Experiencia</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res_staff && $res_staff->num_rows > 0) {
                    while ($fila = $res_staff->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td class='izq'><strong>" . $fila['nombre'] . "</strong></td>";
                        echo "<td>" . $fila['rol'] . "</td>";
                        echo "<td>" . $fila['departamento'] . "</td>";
                        echo "<td class='izq'>" . $fila['experiencia'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Sin staff registrado.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
<?php
$conexion->close();
?>