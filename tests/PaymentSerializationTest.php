<?php

namespace Cielo\API30\Tests;

use Cielo\API30\Ecommerce\Address;
use Cielo\API30\Ecommerce\Customer;
use Cielo\API30\Ecommerce\CreditCard;
use Cielo\API30\Ecommerce\DebitCard;
use Cielo\API30\Ecommerce\ExternalAuthentication;
use Cielo\API30\Ecommerce\Payment;
use Cielo\API30\Ecommerce\PixPayment;
use Cielo\API30\Ecommerce\QrCodePayment;
use Cielo\API30\Ecommerce\RecurrentPayment;
use Cielo\API30\Ecommerce\Sale;
use Cielo\API30\Ecommerce\Wallet;
use PHPUnit\Framework\TestCase;

class PaymentSerializationTest extends TestCase
{
    public function test_pix_payment_population_and_serialization(): void
    {
        $pix = new PixPayment();
        $data = new \stdClass();
        $data->QrCodeBase64Image = 'base64_image_data';
        $data->QrCodeString = 'qr_code_string_data';
        $data->ExpirationDate = 3600;

        $pix->populate($data);

        $this->assertEquals('base64_image_data', $pix->getQrCodeBase64());
        $this->assertEquals('qr_code_string_data', $pix->getQrCodeString());
        $this->assertEquals(3600, $pix->getExpirationDate());

        $serialized = $pix->jsonSerialize();
        $this->assertArrayHasKey('qrCodeBase64', $serialized);
        $this->assertArrayHasKey('qrCodeString', $serialized);
        $this->assertArrayHasKey('expirationDate', $serialized);
    }

    public function test_qrcode_payment_population_and_serialization(): void
    {
        $qrCode = new QrCodePayment();
        $data = new \stdClass();
        $data->QrCodeBase64 = 'qr_base64';
        $data->QrCodeString = 'qr_string';
        $data->MerchantOrderId = 'order_123';

        $qrCode->populate($data);

        $this->assertEquals('qr_base64', $qrCode->getQrCodeBase64());
        $this->assertEquals('qr_string', $qrCode->getQrCodeString());
        $this->assertEquals('order_123', $qrCode->getMerchantOrderId());

        $serialized = $qrCode->jsonSerialize();
        $this->assertArrayHasKey('qrCodeBase64', $serialized);
        $this->assertArrayHasKey('qrCodeString', $serialized);
        $this->assertArrayHasKey('merchantOrderId', $serialized);
    }

    public function test_wallet_population_and_serialization(): void
    {
        $wallet = new Wallet();
        $wallet->setType(Wallet::APPLE_PAY)
            ->setWalletKey('key_abc')
            ->setEci('5')
            ->setCavv('cavv_123');

        $serialized = $wallet->jsonSerialize();
        $this->assertEquals(Wallet::APPLE_PAY, $serialized['type']);
        $this->assertEquals('key_abc', $serialized['walletKey']);

        $data = new \stdClass();
        $data->Type = 'GooglePay';
        $data->WalletKey = 'key_xyz';
        $data->Eci = '7';
        $data->Cavv = 'cavv_xyz';

        $wallet->populate($data);
        $this->assertEquals(Wallet::GOOGLE_PAY, $wallet->getType());
        $this->assertEquals('key_xyz', $wallet->getWalletKey());
    }

    public function test_debit_card_population_and_serialization(): void
    {
        $card = new DebitCard();
        $card->setCardNumber('1234567890123456')
            ->setHolder('John Doe')
            ->setExpirationDate('12/2030')
            ->setSecurityCode('123')
            ->setBrand(CreditCard::VISA);

        $serialized = $card->jsonSerialize();
        $this->assertEquals('1234567890123456', $serialized['cardNumber']);
        $this->assertEquals('John Doe', $serialized['holder']);

        $data = new \stdClass();
        $data->CardNumber = '6543210987654321';
        $data->Holder = 'Jane Doe';
        $data->ExpirationDate = '11/2029';
        $data->Brand = 'Master';

        $card->populate($data);
        $this->assertEquals('6543210987654321', $card->getCardNumber());
        $this->assertEquals('Jane Doe', $card->getHolder());
    }

    public function test_external_authentication_population_and_serialization(): void
    {
        $auth = new ExternalAuthentication();
        $data = new \stdClass();
        $data->Cavv = 'cavv_val';
        $data->Xid = 'xid_val';
        $data->Eci = 'eci_val';
        $data->Version = '2.1.0';
        $data->ReferenceId = 'ref_123';

        $auth->populate($data);
        $this->assertEquals('cavv_val', $auth->getCavv());
        $this->assertEquals('xid_val', $auth->getXid());
        $this->assertEquals('eci_val', $auth->getEci());
        $this->assertEquals('2.1.0', $auth->getVersion());
        $this->assertEquals('ref_123', $auth->getReferenceId());

        $serialized = $auth->jsonSerialize();
        $this->assertEquals('2.1.0', $serialized['version']);
    }

    public function test_payment_has_new_relations(): void
    {
        $payment = new Payment(1000);
        $payment->debitCard('123', CreditCard::MASTERCARD);
        $this->assertEquals(Payment::PAYMENTTYPE_DEBITCARD, $payment->getType());
        $this->assertInstanceOf(DebitCard::class, $payment->getDebitCard());

        $payment->wallet(Wallet::APPLE_PAY);
        $this->assertInstanceOf(Wallet::class, $payment->getWallet());
        $this->assertEquals(Wallet::APPLE_PAY, $payment->getWallet()->getType());
    }
}
