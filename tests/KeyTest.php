<?php declare(strict_types=1);
/**
 * Bright Nucleus Keys.
 *
 * Validatable key objects.
 *
 * @package   BrightNucleus\Keys
 * @author    Alain Schlesser <alain.schlesser@gmail.com>
 * @license   MIT
 * @link      https://www.brightnucleus.com/
 * @copyright 2017 Alain Schlesser, Bright Nucleus
 */

namespace BrightNucleus\Keys;

use PHPUnit\Framework\TestCase;
use BrightNucleus\Keys\Exception\FailedToValidate;

/**
 * Class KeyTest.
 *
 * @since  0.1.0
 *
 * @author Alain Schlesser <alain.schlesser@gmail.com>
 */
final class KeyTest extends TestCase
{

    const TEST_KEY = 'testKey';
    const SERIALIZED_TEST_KEY = 'C:22:"BrightNucleus\Keys\Key":14:{s:7:"testKey";}';
    const JSON_TEST_KEY = '"testKey"';

    /**
     * Test whether the class can be instantiated.
     *
     * @since 0.1.0
     *
     * @test
     */
    public function it_can_be_instantiated()
    {
        $object = new Key(self::TEST_KEY);
        $this->assertInstanceOf(Key::class, $object);
    }

    /**
     * Test whether the class can be cast to a string.
     *
     * @since 0.1.0
     *
     * @test
     */
    public function it_can_be_cast_to_string()
    {
        $object = new Key(self::TEST_KEY);
        $this->assertEquals(self::TEST_KEY, (string)$object);
    }

    /**
     * Test whether the class can be serialized.
     *
     * @since 0.1.0
     *
     * @test
     */
    public function it_can_be_serialized()
    {
        $object     = new Key(self::TEST_KEY);
        $serialized = serialize($object);
        $this->assertStringStartsWith('O:', $serialized);
        $this->assertSame(self::TEST_KEY, (string) unserialize($serialized));
        $this->assertSame(serialize(self::TEST_KEY), $object->serialize());
    }

    /**
     * Test whether the class can be unserialized.
     *
     * @since 0.1.0
     *
     * @test
     */
    public function it_can_be_unserialized()
    {
        $serialized = self::SERIALIZED_TEST_KEY;
        $object     = unserialize($serialized);
        $this->assertInstanceOf(Key::class, $object);
        $this->assertEquals(self::TEST_KEY, (string)$object);
    }

    /**
     * Test whether the class can serialized to JSON.
     *
     * @since 0.1.0
     *
     * @test
     */
    public function it_can_be_serialized_to_json()
    {
        $object     = new Key(self::TEST_KEY);
        $serialized = json_encode($object);
        $this->assertEquals(self::JSON_TEST_KEY, $serialized);
    }

    public function testBaseKeysKeepEmptyAndNumericStrings(): void
    {
        foreach (['', '0', '007', "a\0b"] as $value) {
            $key = new Key($value);
            self::assertTrue(Key::isValid($value));
            self::assertSame($value, (string) unserialize(serialize($key)));
            self::assertSame($value, json_decode(json_encode($key)));
        }
    }

    public function testConstructorUsesTheSubclassValidationRule(): void
    {
        $this->expectException(FailedToValidate::class);
        new class ('') extends Key {
            public function validate($value)
            {
                if ($value === '') {
                    throw FailedToValidate::fromValueForClass($value, static::class);
                }
                return $value;
            }
        };
    }

    public function testNestedKeysShareReferencesWithTheSurroundingRecord(): void
    {
        require_once __DIR__ . '/CompositeKey.php';

        $part = new Key('007');
        $object = new CompositeKey($part);
        $list = new CompositeKey([$part, $part]);

        [$object, $part, $list] = unserialize(serialize([$object, $part, $list]));

        self::assertSame('007', (string) $part);
        self::assertSame($part, $object->jsonSerialize());
        self::assertSame([$part, $part], $list->jsonSerialize());
    }

    public function testModernSerializationDelegatesToConsumerPayloadHooks(): void
    {
        $key = new class ('007') extends Key {
            public function validate($value)
            {
                return new Key($value);
            }

            public function serialize(): string
            {
                return 'id=' . $this->data;
            }

            public function unserialize($serialized)
            {
                $this->data = substr($serialized, 3);
            }
        };
        $record = $key->__serialize();
        self::assertSame(['payload' => 'id=007'], $record);
        $key->__unserialize(['payload' => 'id=008']);
        self::assertSame('008', (string) $key);
    }

    public function testSubclassesCanKeepUntypedMagicMethods(): void
    {
        $key = new class ('007') extends Key {
            public function __serialize()
            {
                return ['id' => $this->data];
            }

            public function __unserialize(array $data)
            {
                $this->data = $data['id'];
            }
        };
        self::assertSame(['id' => '007'], $key->__serialize());
        $key->__unserialize(['id' => '008']);
        self::assertSame('008', (string) $key);
    }
}
