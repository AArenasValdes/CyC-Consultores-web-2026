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

// ======================
// Validar reCAPTCHA
// ======================
$recaptcha_secret = '6LeGDBksAAAAABZo_oFjImgGF0A9BSPFjRS707PD'; 
$recaptcha_response = $data['g-recaptcha-response'] ?? '';

if (empty($recaptcha_response)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'reCAPTCHA faltante'
    ]);
    exit;
}

$verify_url = "https://www.google.com/recaptcha/api/siteverify";
$verify_data = [
    'secret'   => $recaptcha_secret,
    'response' => $recaptcha_response
];

$verify_response = file_get_contents($verify_url . '?' . http_build_query($verify_data));
$captcha_result = json_decode($verify_response);

if (!$captcha_result || !$captcha_result->success) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Validación de reCAPTCHA fallida'
    ]);
    exit;
}

// ======================
// Datos del formulario
// ======================
$nombre   = htmlspecialchars($data['nombre'] ?? '');
$empresa  = htmlspecialchars($data['empresa'] ?? '');
$email    = htmlspecialchars($data['email'] ?? '');
$telefono = htmlspecialchars($data['telefono'] ?? '');
$mensaje  = nl2br(htmlspecialchars($data['mensaje'] ?? ''));
$fecha    = date('d-m-Y H:i');

// ======================
// Validaciones básicas
// ======================
if (empty($nombre) || empty($email) || empty($mensaje)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Nombre, correo y mensaje son obligatorios'
    ]);
    exit;
}

// ======================
// Configurar correo
// ======================
$to      = 'contacto@consultorescyc.cl'; // <-- destinatario final
$subject = "Nuevo mensaje de contacto - CyC Consultores";

$email_body = "
<!DOCTYPE html>
<html>
<head>
  <meta charset='UTF-8'>
  <style>
    body { font-family: Arial, sans-serif; color: #111827; }
    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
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
      <h1>Nuevo mensaje de contacto</h1>
      <p style='margin-top:4px;'>$fecha</p>
    </div>
    <div class='content'>
      <div class='field'>
        <div class='label'>Nombre</div>
        <div class='value'>$nombre</div>
      </div>
      <div class='field'>
        <div class='label'>Empresa</div>
        <div class='value'>".($empresa ?: 'No especificada')."</div>
      </div>
      <div class='field'>
        <div class='label'>Correo electrónico</div>
        <div class='value'>$email</div>
      </div>
      <div class='field'>
        <div class='label'>Teléfono</div>
        <div class='value'>".($telefono ?: 'No especificado')."</div>
      </div>
      <hr>
      <div class='field'>
        <div class='label'>Mensaje</div>
        <div class='value'>$mensaje</div>
      </div>
    </div>
    <div class='footer'>
      Este correo fue generado automáticamente desde el formulario de contacto de CyC Consultores.<br>
      Puedes responder directamente a <strong>$email</strong>.
    </div>
  </div>
</body>
</html>
";

// Headers
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: Formulario Contacto CyC <noreply@consultorescyc.cl>\r\n";
$headers .= "Reply-To:" . $email . "\r\n";

// ======================
// Enviar correo
// ======================
if (mail($to, $subject, $email_body, $headers)) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Mensaje enviado correctamente'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al enviar el correo. Intenta más tarde.'
    ]);
}
