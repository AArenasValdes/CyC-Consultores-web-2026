<?php
// Configuración de headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Leer datos JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit;
}

// -------------------- Validar reCAPTCHA --------------------
$recaptcha_secret = '6LeGDBksAAAAABZo_oFjImgGF0A9BSPFjRS707PD';
$recaptcha_response = $data['g-recaptcha-response'] ?? '';

if (empty($recaptcha_response)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'reCAPTCHA faltante']);
    exit;
}

$verify_url = "https://www.google.com/recaptcha/api/siteverify";
$verify_data = [
    'secret' => $recaptcha_secret,
    'response' => $recaptcha_response
];

$verify_response = file_get_contents($verify_url . '?' . http_build_query($verify_data));
$captcha_result = json_decode($verify_response);

if (empty($captcha_result->success)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Validación de reCAPTCHA fallida']);
    exit;
}

// -------------------- Validación mínima obligatoria --------------------
$nombre = trim($data['nombre'] ?? '');
$email  = trim($data['email'] ?? '');

if ($nombre === '' || $email === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nombre y correo son obligatorios']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Correo inválido']);
    exit;
}

// -------------------- Campos opcionales --------------------
$empresa = trim($data['empresa'] ?? '');
$telefonoRaw = trim($data['telefono'] ?? ''); // viene sin +56
$telefono = ($telefonoRaw !== '') ? '+56' . $telefonoRaw : '';
$comentarios = trim($data['comentarios'] ?? '');
$curso = trim($data['curso'] ?? '');
$fecha = date('d-m-Y H:i');

// Sanitizar para HTML
$nombreEsc = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
$emailEsc = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$empresaEsc = htmlspecialchars($empresa, ENT_QUOTES, 'UTF-8');
$telefonoEsc = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');
$comentariosEsc = htmlspecialchars($comentarios, ENT_QUOTES, 'UTF-8');
$cursoEsc = htmlspecialchars($curso, ENT_QUOTES, 'UTF-8');

// Destinatario
$to = 'contacto@consultorescyc.cl';

// Asunto
$subject = "Nueva Cotización: " . ($cursoEsc !== '' ? $cursoEsc : 'Curso no informado');

// Email HTML
$message = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #0b1a33; color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #0b1a33; display: block; margin-bottom: 5px; }
        .value { color: #4b5563; background: white; padding: 10px; border-radius: 4px; }
        .footer { background: #f3f4f6; padding: 15px; text-align: center; font-size: 12px; color: #6b7280; border-radius: 0 0 8px 8px; }
        hr { border: none; border-top: 1px solid #e5e7eb; margin: 20px 0; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1 style='margin: 0; font-size: 24px;'>📋 Nueva Solicitud de Cotización</h1>
            <p style='margin: 5px 0 0 0; opacity: 0.9; font-size: 14px;'>$fecha</p>
        </div>

        <div class='content'>
            <div class='field'>
                <span class='label'>🎓 Curso:</span>
                <div class='value'>".($cursoEsc !== '' ? $cursoEsc : "No informado")."</div>
            </div>

            <hr>

            <div class='field'>
                <span class='label'>👤 Nombre:</span>
                <div class='value'>$nombreEsc</div>
            </div>

            <div class='field'>
                <span class='label'>📧 Email:</span>
                <div class='value'>$emailEsc</div>
            </div>

            ".($empresaEsc !== '' ? "
            <div class='field'>
                <span class='label'>🏢 Empresa:</span>
                <div class='value'>$empresaEsc</div>
            </div>
            " : "")."

            ".($telefonoEsc !== '' ? "
            <div class='field'>
                <span class='label'>📱 Teléfono:</span>
                <div class='value'>$telefonoEsc</div>
            </div>
            " : "")."

            ".($comentariosEsc !== '' ? "
            <hr>
            <div class='field'>
                <span class='label'>💭 Comentarios adicionales:</span>
                <div class='value'>$comentariosEsc</div>
            </div>
            " : "")."
        </div>

        <div class='footer'>
            <p style='margin: 0;'>Este correo fue enviado automáticamente desde el formulario web de CyC Consultores.</p>
            <p style='margin: 5px 0 0 0;'>📧 Responde directamente a <strong>$emailEsc</strong> para contactar al solicitante.</p>
        </div>
    </div>
</body>
</html>
";

// Headers del email
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: Formulario Web CyC <noreply@consultorescyc.cl>\r\n";
$headers .= "Reply-To: $emailEsc\r\n";

// Enviar email
if (mail($to, $subject, $message, $headers)) {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Cotización enviada correctamente']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al enviar el correo. Por favor, intenta más tarde.']);
}
?>
