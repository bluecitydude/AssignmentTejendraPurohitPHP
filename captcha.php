<?php
/**
 * CAPTCHA Generator
 * 
 * Generates a random 5-character CAPTCHA code and renders it as a PNG image
 * Stores the code in session for verification against user input
 * Creates visual noise (lines) for security
 * 
 * @file captcha.php
 * @version 1.0
 * @author AI
 * @session Uses $_SESSION['captcha'] to store generated code
 * @outputs PNG image with CAPTCHA text
 */

session_start();

// Generate random captcha (5 characters)
$code = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);

// Store in session
$_SESSION['captcha'] = $code;

// Create image
$image = imagecreate(120, 40);

// Colors
$bg = imagecolorallocate($image, 255, 255, 255); // white
$text_color = imagecolorallocate($image, 0, 0, 0); // black

// Add noise (lines)
for($i = 0; $i < 5; $i++){
    imageline($image, rand(0,120), rand(0,40), rand(0,120), rand(0,40), $text_color);
}

// Add captcha text
imagestring($image, 5, 30, 10, $code, $text_color);

// Output image
header("Content-type: image/png");
imagepng($image);
?>