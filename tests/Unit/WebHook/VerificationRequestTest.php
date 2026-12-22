<?php

namespace Netflie\WhatsAppCloudApi\Tests\Unit\WebHook;

use Netflie\WhatsAppCloudApi\WebHook\VerificationRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @group unit
 */
final class VerificationRequestTest extends TestCase
{
    public function test_verification_request_succeeded()
    {
        $verification_request = new VerificationRequest('super-secret');

        $response = $verification_request->validate([
            'hub_mode' => 'subscribe',
            'hub_verify_token' => 'super-secret',
            'hub_challenge' => 'challenge_code',
        ]);

        $this->assertEquals('challenge_code', $response);
        $this->assertEquals(200, $verification_request->responseCode());
    }

    #[DataProvider('invalidPayloads')]
    public function test_verification_request_fails_without_returning_the_challenge(array $payload)
    {
        $verification_request = new VerificationRequest('super-secret');

        $response = $verification_request->validate($payload);

        $this->assertSame('', $response);
        $this->assertEquals(403, $verification_request->responseCode());
    }

    public static function invalidPayloads(): array
    {
        $challenge = '<script>alert(1)</script>';

        return [
            'wrong token' => [[
                'hub_mode' => 'subscribe',
                'hub_verify_token' => 'bad-super-secret',
                'hub_challenge' => $challenge,
            ]],
            'missing token' => [[
                'hub_mode' => 'subscribe',
                'hub_challenge' => $challenge,
            ]],
            'non-string token' => [[
                'hub_mode' => 'subscribe',
                'hub_verify_token' => ['super-secret'],
                'hub_challenge' => $challenge,
            ]],
            'wrong mode' => [[
                'hub_mode' => 'unsubscribe',
                'hub_verify_token' => 'super-secret',
                'hub_challenge' => $challenge,
            ]],
        ];
    }
}
