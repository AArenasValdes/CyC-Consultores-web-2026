<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Solo POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit;
}

// Necesitamos multipart/form-data para adjuntar CV
if (!isset($_POST["nombres"]) || !isset($_POST["correo"]) || !isset($_POST["especialidad"])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Faltan campos obligatorios"]);
    exit;
}

// Sanitizar
$nombres      = htmlspecialchars(trim($_POST["nombres"]));
$apellidos    = htmlspecialchars(trim($_POST["apellidos"] ?? ""));
$correo       = htmlspecialchars(trim($_POST["correo"]));
$telefono     = htmlspecialchars(trim($_POST["telefono"]));
$especialidad = htmlspecialchars(trim($_POST["especialidad"]));
$reuf         = htmlspecialchars(trim($_POST["reuf"] ?? "No especifica"));
$experiencia  = htmlspecialchars(trim($_POST["experiencia"]));
$fecha        = date("d-m-Y H:i");

// Manejo del archivo PDF
$cvAdjunto = null;
$boundary  = md5(time());

if (!empty($_FILES["cv"]["tmp_name"]) && $_FILES["cv"]["error"] === UPLOAD_ERR_OK) {
    $cvAdjunto = chunk_split(base64_encode(file_get_contents($_FILES["cv"]["tmp_name"])));
    $cvNombre  = $_FILES["cv"]["name"];
}

// Destinatario
$to = "contacto@consultorescyc.cl";
$subject = "Nueva Postulación - $nombres $apellidos ($especialidad)";
$subject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$fromName = 'Postulación CyC';
$fromNameEnc = '=?UTF-8?B?' . base64_encode($fromName) . '?=';

// Cuerpo HTML
$mensajeHtml = "
<html><body>
<h2 style='color:#0b1a33;'>Nueva Postulación</h2>
<p><strong>Fecha:</strong> $fecha</p>
<hr>
<p><strong>Nombres:</strong> $nombres</p>
<p><strong>Apellidos:</strong> $apellidos</p>
<p><strong>Correo:</strong> $correo</p>
<p><strong>Teléfono:</strong> +56 $telefono</p>
<p><strong>Especialidad:</strong> $especialidad</p>
<p><strong>REUF:</strong> $reuf</p>
<hr>
<p><strong>Experiencia:</strong><br>" . nl2br($experiencia) . "</p>
</body></html>
";

// Headers para mail con o sin adjunto
$headers  = "From: $fromNameEnc <noreply@consultorescyc.cl>\r\n";
$headers .= "Reply-To: $correo\r\n";
$headers .= "MIME-Version: 1.0\r\n";

if ($cvAdjunto) {
    // MULTIPART CON ARCHIVO
    $headers .= "Content-Type: multipart/mixed; boundary=\"".$boundary."\"\r\n\r\n";
    $cuerpo  = "--$boundary\r\n";
    $cuerpo .= "Content-Type: text/html; charset=\"UTF-8\"\r\n";
    $cuerpo .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $cuerpo .= $mensajeHtml . "\r\n\r\n";

    $cuerpo .= "--$boundary\r\n";
    $cuerpo .= "Content-Type: application/pdf; name=\"$cvNombre\"\r\n";
    $cuerpo .= "Content-Disposition: attachment; filename=\"$cvNombre\"\r\n";
    $cuerpo .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $cuerpo .= $cvAdjunto . "\r\n\r\n";
    $cuerpo .= "--$boundary--";
} else {
    // SIN ARCHIVO
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $cuerpo   = $mensajeHtml;
}

// Enviar correo
if (mail($to, $subject, $cuerpo, $headers)) {
    echo json_encode(["success" => true, "message" => "Postulación enviada correctamente."]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error al enviar la postulación."]);
}
