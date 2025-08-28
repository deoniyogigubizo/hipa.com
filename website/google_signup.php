<?php
// filepath: [google_signup.php](http://_vscodecontentref_/1)
$client_id = "372795611404-tarc03c8pq84hm31s9clmjiiqj1p2mtu.apps.googleusercontent.com";
$redirect_uri = "http://localhost/google-callback.php";
$scope = "email profile";
$auth_url = "https://accounts.google.com/o/oauth2/v2/auth?"
    . "client_id=" . urlencode($client_id)
    . "&redirect_uri=" . urlencode($redirect_uri)
    . "&response_type=code"
    . "&scope=" . urlencode($scope)
    . "&access_type=online";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up with Google</title>
</head>
<body>
    <h2>Sign Up with Google</h2>
    <a href="<?php echo $auth_url; ?>">
        <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png"
             alt="Sign in with Google" style="height:40px;">
    </a>
</body>
</html>

