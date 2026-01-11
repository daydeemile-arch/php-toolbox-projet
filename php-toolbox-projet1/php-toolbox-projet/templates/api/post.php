<?php
header('Content-Type: application/json');
http_response_code(200);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$json = file_get_contents('php://input');
$body = json_decode($json);
$result = null;

if ($body === null) {
    echo json_encode([
        'response' => 'error',
        'message' => 'No data sent'
    ]);
    exit;
}

if (!isset($body->form)) {
    echo json_encode([
        'response' => 'error',
        'message' => 'No form name'
    ]);
    exit;
}

/*
 * NORMALISATION DES FORM NAMES
 */
$form = $body->form;

if ($form === 'cesar_encrypt') {
    $form = 'cesar';
    $reverse = false;
}
elseif ($form === 'cesar_decrypt') {
    $form = 'cesar';
    $reverse = true;
}

switch ($form) {

    case 'percent':
        $percent = $body->percent ?? null;
        $of = $body->of ?? null;
        $result = getPercent($percent, $of, $body->result ?? null);

        echo json_encode([
            'response' => 'success',
            'message' => 'Calcul réussi',
            'data' => ['result' => $result]
        ]);
        break;

    case 'regle-de-trois':
        $result = ruleOfThird($body->a, $body->b, $body->c);

        echo json_encode([
            'response' => 'success',
            'message' => 'Calcul réussi',
            'data' => ['result' => $result]
        ]);
        break;

    case 'cesar':
        $text = $reverse ? $body->result : $body->clear;
        $key = intval($body->key);

        $output = cesar($text, $key, $reverse);

        echo json_encode([
            'response' => 'success',
            'message' => 'Calcul réussi',
            'data' => [
                $reverse ? 'clear' : 'result' => $output
            ]
        ]);
        break;

    case 'euros-dollars':
        $result = convertEuroDollars($body->EUR ?? null, $body->USD ?? null);

        echo json_encode([
            'response' => 'success',
            'message' => 'Calcul réussi',
            'data' => ['result' => $result]
        ]);
        break;
}

logSubmitToDatabase($body, $result);
exit;