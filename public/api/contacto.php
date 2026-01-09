<?php
// Encabezados básicos para API JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Solo permitir POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
    exit;
}

// Leer el body como JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Datos inválidos'
    ]);
    exit;
}

// Datos principales del formulario
$nombre   = trim($data['nombre'] ?? '');
$empresa  = trim($data['empresa'] ?? '');
$email    = trim($data['email'] ?? '');
$telefonoRaw = trim($data['telefono'] ?? '');
$telefonoDigits = preg_replace('/\D+/', '', $telefonoRaw); // solo números

// Si viene vacío => opcional OK
if ($telefonoDigits === '') {
    $telefono = '';
} else {
    // Si viene con 9 dígitos (formato típico sin país), le agregamos +56
    if (strlen($telefonoDigits) === 9) {
        $telefono = '+56' . $telefonoDigits;
    } else {
        // Si ya viene con país u otro formato, lo dejamos con '+' si aplica
        $telefono = (str_starts_with($telefonoRaw, '+')) ? $telefonoRaw : $telefonoDigits;
    }
}

$asunto   = trim($data['asunto'] ?? '');
$mensaje  = trim($data['mensaje'] ?? '');

// Datos opcionales si eligió "Capacitaciones"
$area             = trim($data['area'] ?? '');
$curso            = trim($data['curso'] ?? '');
$cantidadAlumnos  = trim($data['cantidad_alumnos'] ?? '');
$modalidad        = trim($data['modalidad'] ?? '');

// Validaciones mínimas
if ($nombre === '' || $email === '' || $asunto === '' || $mensaje === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Nombre, correo, asunto y mensaje son obligatorios.'
    ]);
    exit;
}

$fecha = date('d-m-Y H:i');

// Destinatario y asunto del correo
$to      = 'contacto@consultorescyc.cl';
$subject = "Nueva consulta web - $asunto";

// Armar cuerpo del correo en HTML
$mensajeHtml = "
<!DOCTYPE html>
<html>
<head>
  <meta charset='UTF-8'>
  <style>
    body { font-family: Arial, sans-serif; color: #111827; }
    .container { max-width: 640px; margin: 0 auto; padding: 20px; }
    .header { background-color: #0b1a33; color: #fff; padding: 16px; border-radius: 8px 8px 0 0; }
    .header h1 { margin: 0; font-size: 20px; }
    .content { border: 1px solid #e5e7eb; border-top: none; padding: 16px; background-color: #f9fafb; }
    .field { margin-bottom: 12px; }
    .label { font-weight: bold; color: #0b1a33; }
    .value { margin-top: 4px; }
    .footer { font-size: 12px; color: #6b7280; margin-top: 16px; text-align: center; }
    hr { border: none; border-top: 1px solid #e5e7eb; margin: 16px 0; }
  </style>
</head>
<body>
  <div class='container'>
    <div class='header'>
      <h1>Nueva consulta desde el formulario general</h1>
      <p style='margin-top:4px;'>$fecha</p>
    </div>
    <div class='content'>
      <div class='field'>
        <div class='label'>Nombre</div>
        <div class='value'>" . htmlspecialchars($nombre) . "</div>
      </div>
      <div class='field'>
        <div class='label'>Empresa</div>
        <div class='value'>" . ($empresa !== '' ? htmlspecialchars($empresa) : 'No especificada') . "</div>
      </div>
      <div class='field'>
        <div class='label'>Correo electrónico</div>
        <div class='value'>" . htmlspecialchars($email) . "</div>
      </div>
      <div class='field'>
        <div class='label'>Teléfono</div>
        <div class='value'>" . ($telefono !== '' ? htmlspecialchars($telefono) : 'No especificado') . "</div>

      </div>
      <div class='field'>
        <div class='label'>Asunto</div>
        <div class='value'>" . htmlspecialchars($asunto) . "</div>
      </div>
";

if ($asunto === 'capacitaciones') {
    $mensajeHtml .= "
      <hr>
      <div class='field'>
        <div class='label'>Área de especialización</div>
        <div class='value'>" . ($area !== '' ? htmlspecialchars($area) : 'No especificada') . "</div>
      </div>
      <div class='field'>
        <div class='label'>Curso</div>
        <div class='value'>" . ($curso !== '' ? htmlspecialchars($curso) : 'No especificado') . "</div>
      </div>
      <div class='field'>
        <div class='label'>Cantidad de alumnos</div>
        <div class='value'>" . ($cantidadAlumnos !== '' ? htmlspecialchars($cantidadAlumnos) : 'No especificada') . "</div>
      </div>
      <div class='field'>
        <div class='label'>Modalidad</div>
        <div class='value'>" . ($modalidad !== '' ? htmlspecialchars($modalidad) : 'No especificada') . "</div>
      </div>
    ";
}

$mensajeHtml .= "
      <hr>
      <div class='field'>
        <div class='label'>Mensaje</div>
        <div class='value'>" . nl2br(htmlspecialchars($mensaje)) . "</div>
      </div>
    </div>
    <div class='footer'>
      Correo enviado automáticamente desde el formulario general de CyC Consultores.<br>
      Puedes responder directamente a <strong>" . htmlspecialchars($email) . "</strong>.
    </div>
  </div>
</body>
</html>
";

// Headers del correo
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: Formulario Web CyC <noreply@consultorescyc.cl>\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

// Validar correo
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Correo inválido.']);
    exit;
}

// Enviar correo
if (mail($to, $subject, $mensajeHtml, $headers)) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Consulta enviada correctamente.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al enviar el correo. Intenta más tarde.'
    ]);
    exit;
}
?>