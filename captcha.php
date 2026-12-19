<?php
session_start();

$letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$length = 5;
$code = '';
for ($i = 0; $i < $length; $i++) {
    $code .= $letters[rand(0, strlen($letters) - 1)];
}
$_SESSION['captcha'] = $code;

$img = imagecreatefromjpeg(__DIR__ . '/noise.jpg');
$height = imagesy($img);
$font = __DIR__ . '/font.ttf';

for ($i = 0; $i < $length; $i++) {
    $size = rand(18, 30);
    $angle = rand(-15, 15);
    $x = 5 + $i * 40;
    $y = (int)(($height + $size) / 2) + rand(-2, 2);
    $color = imagecolorallocate($img, rand(0, 90), rand(0, 90), rand(0, 90));
    imagettftext($img, $size, $angle, $x, $y, $color, $font, $code[$i]);
}

header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagejpeg($img);
imagedestroy($img);
