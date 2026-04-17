<?php

namespace Src;

use OpenApi\Attributes as OAT;

#[OAT\Schema(required: ['token'])]
class Token {
	private const ENCRYPTION_CIPHER = "aes-128-gcm";

	/**
	 * Get the encryption key from environment variable instead of hardcoding.
	 * Set DVWA_TOKEN_ENCRYPTION_KEY env var or define the constant in config.
	 */
	private static function getEncryptionKey(): string {
		$key = getenv('DVWA_TOKEN_ENCRYPTION_KEY');
		if ($key !== false && strlen($key) > 0) {
			return $key;
		}
		if (defined('DVWA_TOKEN_ENCRYPTION_KEY')) {
			return DVWA_TOKEN_ENCRYPTION_KEY;
		}
		// No hardcoded fallback — fail loudly if key not configured
		throw new \RuntimeException(
			'DVWA_TOKEN_ENCRYPTION_KEY environment variable or constant is not set. '
			. 'Please configure the encryption key in your environment or config file.'
		);
	}

    # Not sure if this is needed
    #[OAT\Property(example: "11111")]
	public string $token;

	private string $secret;
	private int $expires;

	public function __construct () {
	}

	private static function encrypt($cleartext) {
		$ivlen = openssl_cipher_iv_length(self::ENCRYPTION_CIPHER);
		$iv = openssl_random_pseudo_bytes($ivlen);
		$ciphertext = openssl_encrypt($cleartext, self::ENCRYPTION_CIPHER, self::getEncryptionKey(), $options=0, $iv, $tag);
		$ret = base64_encode ($tag . ":::::" . $iv . ":::::" . $ciphertext);
		return $ret;
	}

	private static function decrypt($ciphertext) {
		$str = base64_decode ($ciphertext);
		$bits = explode (":::::", $str);
		if (count ($bits) != 3) {
			return false;
		}
		$value = $bits[2];
		$iv = $bits[1];
		$tag = $bits[0];
		$cleartext = openssl_decrypt($value, self::ENCRYPTION_CIPHER, self::getEncryptionKey(), $options=0, $iv, $tag);
		return $cleartext;
	}
	public function create_token($secret, $expires) {
		$token = self::encrypt (json_encode (array (
						"secret" => $secret,
						"expires" => $expires,
					)));
		return $token;
	}

	public function decrypt_token($token) {
		$decrypted = self::decrypt($token);

		if ($decrypted === false) {
			return false;
		}

		$token = json_decode ($decrypted, true);
		return $token;
	}
}

?>
