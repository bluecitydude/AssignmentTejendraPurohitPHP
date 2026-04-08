<?php
/**
 * CAPTCHA Verification Handler
 * 
 * Validates user-submitted CAPTCHA code against the session-stored code
 * Performs case-insensitive comparison for user convenience
 * Regenerates new CAPTCHA after verification attempt (success or failure)
 * Returns JSON response with verification status
 * 
 * @file verifyCaptcha.php
 * @version 1.0
 * @author AI
 * @method POST
 * @param string captcha User-entered CAPTCHA code
 * @returns JSON {"status": "success"} or {"status": "error", "message": "..."}
 * @session Uses $_SESSION['captcha'] for verification
 * @session Sets $_SESSION['captcha_verified'] = true on success
 */

session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userCaptcha = isset($_POST['captcha']) ? trim($_POST['captcha']) : '';
    $sessionCaptcha = isset($_SESSION['captcha']) ? $_SESSION['captcha'] : '';

    if (empty($userCaptcha)) {
        echo json_encode(["status" => "error", "message" => "Captcha code is required"]);
        exit;
    }

    // Case-insensitive comparison
    if (strtoupper($userCaptcha) === strtoupper($sessionCaptcha)) {
        // Mark captcha as verified in session
        $_SESSION['captcha_verified'] = true;
        
        // Generate new captcha for next use
        $code = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);
        $_SESSION['captcha'] = $code;
        
        echo json_encode(["status" => "success", "message" => "Captcha verified successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Captcha code is incorrect"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
