<?php

namespace MeetTheBlock\Tests;

use MeetTheBlock\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    public function testIsNotEmptyWithValidString(): void
    {
        $this->assertTrue(Validator::isNotEmpty('valid string'));
    }

    public function testIsNotEmptyWithEmptyString(): void
    {
        $this->assertFalse(Validator::isNotEmpty(''));
    }

    public function testIsNotEmptyWithWhitespace(): void
    {
        $this->assertFalse(Validator::isNotEmpty('   '));
    }

    public function testIsNotEmptyWithNull(): void
    {
        $this->assertFalse(Validator::isNotEmpty(null));
    }

    public function testIsValidNameWithValidName(): void
    {
        $this->assertTrue(Validator::isValidName('John'));
        $this->assertTrue(Validator::isValidName('Mary Jane'));
        $this->assertTrue(Validator::isValidName("O'Brien"));
        $this->assertTrue(Validator::isValidName('Smith-Jones'));
        $this->assertTrue(Validator::isValidName('José'));
    }

    public function testIsValidNameWithInvalidName(): void
    {
        $this->assertFalse(Validator::isValidName(''));
        $this->assertFalse(Validator::isValidName(null));
        $this->assertFalse(Validator::isValidName('123'));
        $this->assertFalse(Validator::isValidName('John@Doe'));
        $this->assertFalse(Validator::isValidName('<script>alert("xss")</script>'));
    }

    public function testIsValidAddressWithValidAddress(): void
    {
        $this->assertTrue(Validator::isValidAddress('123 Main St'));
        $this->assertTrue(Validator::isValidAddress('456 Oak Avenue, Apt 2B'));
        $this->assertTrue(Validator::isValidAddress('1 First Street'));
    }

    public function testIsValidAddressWithInvalidAddress(): void
    {
        $this->assertFalse(Validator::isValidAddress(''));
        $this->assertFalse(Validator::isValidAddress(null));
        $this->assertFalse(Validator::isValidAddress('No Numbers Here'));
        $this->assertFalse(Validator::isValidAddress('12345'));
    }

    public function testSanitizeRemovesHtmlTags(): void
    {
        $input = '<script>alert("xss")</script>Hello';
        $expected = 'alert(&quot;xss&quot;)Hello';
        $this->assertEquals($expected, Validator::sanitize($input));
    }

    public function testSanitizeHandlesNull(): void
    {
        $this->assertEquals('', Validator::sanitize(null));
    }

    public function testSanitizeTrimsWhitespace(): void
    {
        $this->assertEquals('test', Validator::sanitize('  test  '));
    }

    public function testSanitizeEncodesSpecialCharacters(): void
    {
        $input = 'Test & <test> "quotes"';
        $result = Validator::sanitize($input);
        $this->assertStringContainsString('&amp;', $result);
        $this->assertStringContainsString('&quot;', $result);
    }
}
