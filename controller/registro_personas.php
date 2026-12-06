<?php

//session_start(); // Iniciamos la sesión para poder usar variables de sesión

// Comprueba que el botón con name="btn_registrar" haya sido enviado y no esté vacío
if (!empty($_POST["btn_registrar"])) {
    // Cambiamos and por && ya que es mayor mente utilizado en PHP y es más legible, aunque ambos funcionan igual
    if (!empty($_POST["nombre"]) && !empty($_POST["gmail"]) && !empty($_POST["genero"]) && !empty($_POST["fecha_nacimiento"]) && !empty($_POST["password"])) {

        // Creamos nuevas variables para almacenar los datos recibidos del formulario

        $nombre = trim($_POST["nombre"]); // trim() elimina espacios en blanco al inicio y al final de la cadena
        $gmail = trim($_POST["gmail"]);
        $genero = trim($_POST["genero"]);
        $fecha_nacimiento = trim($_POST["fecha_nacimiento"]);

        # Manejo de duplicados gmail
        $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE gmail = ?"); // Preparamos la consulta SQL para buscar el gmail en la base de datos, ? es un marcador de posición que se reemplazará con el valor real del gmail

        $consulta->bind_param("s", $gmail); // Vinculamos el parámetro de la consulta SQL con la variable correspondiente
        $consulta->execute(); // Ejecutamos la consulta SQL

        $resultado_consulta = $consulta->get_result(); // Obtenemos el resultado de la consulta SQL

        if ($resultado_consulta->num_rows > 0) { // Comprobamos si el resultado de la consulta SQL tiene más de 0 filas, es decir, si el gmail ya existe en la base de datos
            $_SESSION['mensaje'] = "El gmail ya existe en la base de datos, por favor ingrese otro gmail."; // Mostramos un mensaje de error si el gmail ya existe en la base de datos
            header("Location: ../view/usuarios.php"); // Redirigimos al usuario a la página de usuarios.php después de enviar el formulario
            exit(); // Salimos del script para evitar que se ejecute el resto del código
        }

        $consulta->close(); // Cerramos la consulta SQL para liberar recursos

        # INCRIPTACION DE CONTRASEÑA (HASHES)
        //$password = $_POST["password"];
        // Encriptamos la contraseña usando password_hash() con el algoritmo predeterminado (bcrypt)
        // password_hash() genera un hash seguro de la contraseña, lo que hace que sea más difícil para los atacantes obtener la contraseña original incluso si tienen acceso a la base de datos
        // PASSWORD_DEFAULT es un algoritmo de hashing seguro que se recomienda usar para almacenar contraseñas, actualmente utiliza bcrypt utiliza el algoritmo de encriptación más fuerte y seguro disponible en la versión actual de PHP
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

        //Explicacion de la consulta SQL para insertar los datos en la tabla usuarios
        // 1. creamos una variable $sql que almacenará la consulta SQL
        // 2. usamos la variable $conexion que contiene la conexión a la base de datos
        // 3. usamos el método query() para ejecutar la consulta SQL
        // 4. la consulta SQL es un INSERT INTO que inserta los valores de las variables $nombre, $gmail, $genero, $fecha_nacimiento y $password en la tabla usuarios
        // 5. los valores se pasan como una cadena de texto entre comillas simples y separados por comas
        // 6. la consulta SQL se ejecuta y los datos se insertan en la tabla usuarios
        // nota: si un dato es numero no es necesario ponerlo entre comillas simples, pero si es texto o fecha si es necesario ponerlo entre comillas simples
        // $sql = $conexion->query("INSERT INTO usuarios (nombre, gmail, genero, fecha_nacimiento, password) VALUES ('$nombre', '$gmail', '$genero', '$fecha_nacimiento', '$password')");

        #CONSULTAS PREPARADAS (Prepared Statements) para evitar inyecciones SQL
        // Usamos prepared statements para evitar inyecciones SQL
        // prepare hace una cosulta SQL con marcadores de posición (?), que luego se reemplazan con los valores reales usando bind_param
        $sql = $conexion->prepare("INSERT INTO usuarios (nombre, gmail, genero, fecha_nacimiento, password) VALUES (?, ?, ?, ?, ?)");
        // Vinculamos los parámetros de la consulta SQL con las variables correspondientes
        // bind_param() vincula los parámetros de la consulta SQL con las variables correspondientes, en este caso $nombre, $gmail, $genero, $fecha_nacimiento y $password
        // "sssss" indica que los cinco parámetros son de tipo string (s), si fueran enteros sería (i) y si fueran dobles sería (d)
        $sql->bind_param("sssss", $nombre, $gmail, $genero, $fecha_nacimiento, $password);


        // Ejecutamos la consulta SQL y comprobamos si se ejecutó correctamente
        if ($sql->execute()) {
            $_SESSION['mensaje'] = "Los datos se han insertado correctamente en la base de datos.";
        } else {
            $_SESSION['mensaje'] = "Error al insertar los datos en la base de datos: " . $sql->error; // Muestra el error de la consulta SQL si falla
        }
        $sql->close(); // Cerramos la consulta SQL
    } else {
        $_SESSION['mensaje'] = "Algunos campos estan vacios, por favor complete todos los campos.";
    }
    
    # PRG 1 (Post/Redirect/Get) para evitar el reenvío del formulario al actualizar la página
    header("Location: ../view/usuarios.php"); // Redirigimos al usuario a la página de usuarios.php después de enviar el formulario
    exit(); // Salimos del script para evitar que se ejecute el resto del código

}
?>