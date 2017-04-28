<?php
require 'password_compat/lib/password.php';
$EMAILS = array('superuser@vietsol.net', 'root@vietsol.net');
$PASS = 'cham2016@ham.com';
$SECURE = sha1(md5($PASS . 'vs@2014(^!^)'));
function checkhash($string, $hashedString) {
	$fallbacks = array();
	$verified = password_verify($string, $hashedString);
	if (!$verified) {
		// Try the fallbacks
		foreach ($fallbacks as $algo => $fallback) {
			$verified = $fallback['function']($string, $hashedString, $fallback['options']);
			if ($verified) {
				break;
			}

		}
	}
	return $verified;
}
function hashing($string) {
	// Usually caused by an old PHP environment, see
	// https://github.com/cartalyst/sentry/issues/98#issuecomment-12974603
	// and https://github.com/ircmaxell/password_compat/issues/10
	if (!function_exists('password_hash')) {
		throw new \RuntimeException('The function password_hash() does not exist, your PHP environment is probably incompatible. Try running [vendor/ircmaxell/password-compat/version-test.php] to check compatibility or use an alternative hashing strategy.');
	}

	if (($hash = password_hash($string, PASSWORD_DEFAULT)) === false) {
		throw new \RuntimeException('Error generating hash from string, your PHP environment is probably incompatible. Try running [vendor/ircmaxell/password-compat/version-test.php] to check compatibility or use an alternative hashing strategy.');
	}

	return $hash;
}
$exists = in_array($_POST['email'], $EMAILS);
$user = array(
	'email' => $exists ? $_POST['email'] : null,
	'pass' => checkhash($_POST['pass'], hashing($PASS)),
	'secure' => $SECURE == $_POST['secure'] ? true : false,
);
echo json_encode($user);
?>
