<?php

namespace Tests\Unit;

use App\Services\Security\DataMaskingService;
use Tests\TestCase;

class DataMaskingTest extends TestCase
{
    public function test_email_masking(): void
    {
        $this->assertEquals('jo*****e@example.com', DataMaskingService::maskEmail('john.doe@example.com'));
        $this->assertEquals('a*@b.com', DataMaskingService::maskEmail('ab@b.com'));
        $this->assertNull(DataMaskingService::maskEmail(null));
    }

    public function test_phone_masking(): void
    {
        $this->assertEquals('0812****789', DataMaskingService::maskPhone('08123456789'));
        $this->assertNull(DataMaskingService::maskPhone(null));
    }

    public function test_card_masking(): void
    {
        $this->assertEquals('4111********1234', DataMaskingService::maskCard('4111111111111234'));
        $this->assertNull(DataMaskingService::maskCard(null));
    }

    public function test_payload_sanitization_redacts_credentials_and_masks_pii(): void
    {
        $rawPayload = [
            'merchantCode' => 'D12345',
            'api_key' => 'secret_live_key_999',
            'signature' => 'abcdef123456',
            'customer_email' => 'customer@domain.com',
            'phoneNumber' => '081987654321',
            'order_id' => 'NCS-12345',
            'amount' => 150000,
            'nested' => [
                'token' => 'jwt_secret_token',
                'va_number' => '12345678901234',
            ]
        ];

        $sanitized = DataMaskingService::sanitizePayload($rawPayload);

        $this->assertEquals('[REDACTED]', $sanitized['api_key']);
        $this->assertEquals('[REDACTED]', $sanitized['signature']);
        $this->assertEquals('[REDACTED]', $sanitized['nested']['token']);
        $this->assertEquals('cu*****r@domain.com', $sanitized['customer_email']);
        $this->assertEquals('0819*****321', $sanitized['phoneNumber']);
        $this->assertEquals('1234******1234', $sanitized['nested']['va_number']);
        $this->assertEquals('NCS-12345', $sanitized['order_id']);
        $this->assertEquals(150000, $sanitized['amount']);
    }
}
