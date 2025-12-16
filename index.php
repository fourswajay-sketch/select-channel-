<?php
$target = "https://cdn.zimotv.com/v5/handler.php";

// ongeza query
if (!empty($_SERVER['QUERY_STRING'])) {
    $target .= "?" . $_SERVER['QUERY_STRING'];
}

$ch = curl_init($target);

// headers kutoka kwa client (Range ni muhimu)
$headers = [];
if (isset($_SERVER['HTTP_RANGE'])) {
    $headers[] = "Range: " . $_SERVER['HTTP_RANGE'];
}

$headers[] = "Referer: https://zimotv.com/";
$headers[] = "Origin: https://cdn.zimotv.com";
$headers[] = "User-Agent: Mozilla/5.0";

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => false,
    CURLOPT_HEADER => false,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_HTTPHEADER => $headers,

    // muhimu kwa streaming
    CURLOPT_BUFFERSIZE => 8192,
    CURLOPT_NOPROGRESS => true,

    // output moja kwa moja
    CURLOPT_WRITEFUNCTION => function($ch, $data) {
        echo $data;
        flush();
        return strlen($data);
    },

    // headers callback
    CURLOPT_HEADERFUNCTION => function($ch, $header) {
        if (
            stripos($header, "Content-Type") !== false ||
            stripos($header, "Content-Length") !== false ||
            stripos($header, "Content-Range") !== false ||
            stripos($header, "Accept-Ranges") !== false
        ) {
            header(trim($header));
        }
        return strlen($header);
    }
]);

curl_exec($ch);
curl_close($ch);
