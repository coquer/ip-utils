<?php

declare(strict_types=1);

namespace Tests\Address;

use PHPUnit\Framework\Attributes\DataProvider;
use IpUtils\Address\IPv4;
use PHPUnit\Framework\TestCase;
use UnexpectedValueException;

final class IPv4Test extends TestCase
{
    #[DataProvider('addressProvider')]
    public function testIsValid($address, $expected)
    {
        $this->assertEquals($expected, IPv4::isValid($address));

        try {
            $addr = new IPv4($address);

            if ($expected === false) {
                $this->fail('Constructor should fail if invalid IP was given.');
            }
        } catch (UnexpectedValueException $e) {
            if ($expected === true) {
                $this->fail('Constructor should not have thrown up.');
            }
        }
    }

    public static function addressProvider()
    {
        return [
            ['0.0.0.0', true],
            ['127.0.0.1', true],

            ['127.0.0.300', false],
            ['127.0.000.1', false],
            ['127.0. 0.1', false],
            ['127. ', false],
            ['', false],
            ['::1', false],
            ['1.1.1.1/8', false],
            ['1.-.1.1', false],
        ];
    }

    public function testGetExpanded()
    {
        $addr = new IPv4('127.0.0.1');
        $this->assertSame('127.0.0.1', $addr->getExpanded());
    }

    public function testGetCompact()
    {
        $addr = new IPv4('127.0.0.1');
        $this->assertSame('127.0.0.1', $addr->getCompact());
    }

    public function testToString()
    {
        $addr = new IPv4('127.0.0.1');
        $this->assertSame('127.0.0.1', (string)$addr);
    }

    #[DataProvider('loopbackProvider')]
    public function testIsLoopback($address, $expected)
    {
        $address = new IPv4($address);
        $this->assertSame($expected, $address->isLoopback());
    }

    public static function loopbackProvider()
    {
        return [
            ['127.0.0.1', true],
            ['127.0.0.2', true],
            ['127.0.1.0', true],
            ['128.0.0.1', false],
        ];
    }

    #[DataProvider('chunkProvider')]
    public function testGetChunks($address, array $chunks)
    {
        $addr = new IPv4($address);
        $this->assertSame($chunks, $addr->getChunks());
    }

    public static function chunkProvider()
    {
        return [
            ['0.0.0.0', ['0', '0', '0', '0']],
            ['127.0.0.1', ['127', '0', '0', '1']],
        ];
    }

    #[DataProvider('privateProvider')]
    public function testIsPrivate($address, $expected)
    {
        $addr = new IPv4($address);
        $this->assertSame($expected, $addr->isPrivate());
    }

    public static function privateProvider()
    {
        return [
            ['0.0.0.0', false],
            ['192.168.100.15', true],
            ['10.0.0.0', true],
            ['10.0.0.50', true],
            ['10.0.1.50', true],
            ['127.0.0.1', false],
            ['172.16.0.1', true],
            ['172.1.0.1', false],
        ];
    }

    public function testGetLoopback()
    {
        $this->assertTrue(IPv4::getLoopback()->isLoopback());
    }

    #[DataProvider('multicastProvider')]
    public function testIsMulticast($address, $expected)
    {
        $addr = new IPv4($address);
        $this->assertSame($expected, $addr->isMulticast());
    }

    public static function multicastProvider()
    {
        return [
            ['224.0.0.1', true],
            ['220.0.0.2', false],
        ];
    }

    #[DataProvider('linkLocalProvider')]
    public function testIsLinkLocal($address, $expected)
    {
        $addr = new IPv4($address);
        $this->assertSame($expected, $addr->isLinkLocal());
    }

    public static function linkLocalProvider()
    {
        return [
            ['169.254.1.1', true],
            ['169.255.1.1', false],
            ['169.254.0.1', true],
            ['169.254.255.254', true],
            ['169.253.255.255', false],
        ];
    }
}
