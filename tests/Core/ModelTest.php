<?php

namespace Tests\Core;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion;
use Anthropic\Core\Conversion\CoerceState;
use Anthropic\Core\Conversion\ConstantOf;
use Anthropic\Core\Conversion\Contracts\ConverterSource;
use Anthropic\Core\Conversion\DumpState;
use Anthropic\Core\Conversion\ListOf;
use Anthropic\Core\Conversion\MapOf;
use Anthropic\Core\Conversion\UnionOf;
use Anthropic\Core\Util;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class Dog implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required]
    public string $name;

    #[Required('age_years')]
    public int $ageYears;

    /** @var list<string>|null */
    #[Optional]
    public ?array $friends;

    #[Required]
    public ?string $owner;

    /**
     * @param list<string>|null $friends
     */
    public function __construct(
        string $name,
        int $ageYears,
        ?string $owner,
        ?array $friends = null,
    ) {
        $this->initialize();

        $this->name = $name;
        $this->ageYears = $ageYears;
        $this->owner = $owner;

        null !== $friends && $this['friends'] = $friends;
    }
}

class Collar implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Optional]
    public ?string $color;

    #[Optional('serial_number')]
    public ?string $serialNumber;

    #[Optional('fitted_at')]
    public ?\DateTimeInterface $fittedAt;

    public function __construct()
    {
        $this->initialize();
    }
}

class Kennel implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required]
    public string $name;

    #[Optional]
    public ?Collar $collar;

    public function __construct(string $name, ?Collar $collar = null)
    {
        $this->initialize();

        $this->name = $name;

        null !== $collar && $this['collar'] = $collar;
    }
}

class Cat implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required]
    public string $type = 'cat';

    #[Required]
    public string $name;

    public function __construct(string $name)
    {
        $this->initialize();

        $this->name = $name;
    }
}

enum Size: string
{
    case SMALL = 'small';

    case LARGE = 'large';
}

class Crate implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Optional(enum: Size::class)]
    public ?string $size;

    /** @var list<string>|null */
    #[Optional(type: new ListOf(Size::class))]
    public ?array $sizes;

    /** @var array<string, string>|null */
    #[Optional(map: Size::class)]
    public ?array $sizeByDog;

    #[Optional(union: new UnionOf([Size::class, 'int']))]
    public int|string|null $limit;

    public function __construct()
    {
        $this->initialize();
    }
}

enum CommandType: string
{
    case SIT = 'sit';

    case FETCH = 'fetch';
}

class Sit implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required(type: new ConstantOf('sit'))]
    public string $type = 'sit';

    public function __construct()
    {
        $this->initialize();
    }
}

class Fetch implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required(type: new ConstantOf('fetch'))]
    public string $type = 'fetch';

    #[Required('toy_name')]
    public string $toyName;

    #[Optional('toy_color', nullable: true)]
    public ?string $toyColor;

    #[Optional('toy_collar')]
    public ?Collar $toyCollar;

    #[Optional('toy_notes')]
    public mixed $toyNotes;

    public function __construct()
    {
        $this->initialize();
    }
}

final class Command implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return array<string, class-string<BaseModel>>
     */
    public static function variants(): array
    {
        return ['sit' => Sit::class, 'fetch' => Fetch::class];
    }
}

class Routine implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Optional(union: Command::class)]
    public Sit|Fetch|null $command;

    /** @var string|list<Sit|Fetch>|null */
    #[Optional(union: new UnionOf(['string', new ListOf(Command::class)]))]
    public string|array|null $commands;

    public function __construct()
    {
        $this->initialize();
    }
}

class Swim implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required('outing_type', type: new ConstantOf('swim'))]
    public string $outingType = 'swim';

    public function __construct()
    {
        $this->initialize();
    }
}

class Walk implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required('outing_type', type: new ConstantOf('walk'))]
    public string $outingType = 'walk';

    #[Required]
    public int $miles;

    public function __construct()
    {
        $this->initialize();
    }
}

final class Outing implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'outing_type';
    }

    public static function discriminatorProperty(): string
    {
        return 'outingType';
    }

    /**
     * @return array<string, class-string<BaseModel>>
     */
    public static function variants(): array
    {
        return ['swim' => Swim::class, 'walk' => Walk::class];
    }
}

class Microchip implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Required]
    public string $brand;

    #[Required('pin_code')]
    #[Sensitive]
    public string $pinCode;

    #[Optional('old_pin_code', nullable: true)]
    #[Sensitive]
    public ?string $oldPinCode;

    public function __construct()
    {
        $this->initialize();
    }
}

class Shelter implements BaseModel
{
    /** @use SdkModel<array<string, mixed>> */
    use SdkModel;

    #[Optional]
    public ?Microchip $chip;

    /** @var list<Microchip>|null */
    #[Optional(type: new ListOf(Microchip::class))]
    public ?array $chips;

    #[Optional]
    public ?Shelter $branch;

    public function __construct()
    {
        $this->initialize();
    }
}

/**
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
class ModelTest extends TestCase
{
    #[Test]
    public function testBasicGetAndSet(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertEquals(12, $model->ageYears);

        ++$model->ageYears;
        $this->assertEquals(13, $model->ageYears);
    }

    #[Test]
    public function testNullAccess(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertNull($model->owner);
        $this->assertNull($model->friends);
    }

    #[Test]
    public function testArrayGetAndSet(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $model->friends ??= [];
        $this->assertEquals([], $model->friends);
        $model->friends[] = 'Alice';
        $this->assertEquals(['Alice'], $model->friends);
    }

    #[Test]
    public function testNonStringOffsetThrows(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $calls = [
            'offsetExists' => function () use ($model): void {
                // @phpstan-ignore-next-line argument.type
                $model->offsetExists(0);
            },
            'offsetGet' => function () use ($model): void {
                // @phpstan-ignore-next-line argument.type
                $model->offsetGet(0);
            },
            'offsetSet' => function () use ($model): void {
                // @phpstan-ignore-next-line argument.type
                $model->offsetSet(0, 'x');
            },
            'offsetUnset' => function () use ($model): void {
                // @phpstan-ignore-next-line argument.type
                $model->offsetUnset(0);
            },
        ];

        foreach ($calls as $method => $call) {
            try {
                $call();
                $this->fail("Expected {$method}(0) to throw an InvalidArgumentException");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    #[Test]
    public function testDiscernsBetweenNullAndUnset(): void
    {
        $modelUnsetFriends = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $modelNullFriends = new Dog(name: 'bob', ageYears: 12, owner: null);
        $modelNullFriends->friends = null;

        $this->assertEquals(12, $modelUnsetFriends->ageYears);
        $this->assertEquals(12, $modelNullFriends->ageYears);

        $this->assertTrue($modelUnsetFriends->offsetExists('ageYears'));
        $this->assertTrue($modelNullFriends->offsetExists('ageYears'));

        $this->assertNull($modelUnsetFriends->friends);
        $this->assertNull($modelNullFriends->friends);

        $this->assertFalse($modelUnsetFriends->offsetExists('friends'));
        $this->assertTrue($modelNullFriends->offsetExists('friends'));
    }

    #[Test]
    public function testIssetOnOmittedProperties(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertFalse(isset($model->owner));
        $this->assertFalse(isset($model->friends));
    }

    #[Test]
    public function testSerializeBasicModel(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: 'Eve', friends: ['Alice', 'Charlie']);
        $this->assertEquals(
            '{"name":"Bob","age_years":12,"friends":["Alice","Charlie"],"owner":"Eve"}',
            json_encode($model)
        );
    }

    #[Test]
    public function testSerializeModelWithOmittedProperties(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $this->assertEquals(
            '{"name":"Bob","age_years":12,"owner":null}',
            json_encode($model)
        );
    }

    #[Test]
    public function testSerializeModelWithExplicitNull(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        $model->friends = null;
        $this->assertEquals(
            '{"name":"Bob","age_years":12,"friends":null,"owner":null}',
            json_encode($model)
        );
    }

    #[Test]
    public function testSerializeEmptyModel(): void
    {
        $this->assertEquals('{}', json_encode(new Collar));
        $this->assertEquals('{"name":"north","collar":{}}', json_encode(new Kennel(name: 'north', collar: new Collar)));
    }

    #[Test]
    public function testSerializeDateTimeKeepsItsFractionOfASecond(): void
    {
        $cases = [
            ['2026-11-01T12:00:00Z', '{"fitted_at":"2026-11-01T12:00:00+00:00"}'],
            ['2026-11-01T12:00:00.123456Z', '{"fitted_at":"2026-11-01T12:00:00.123456+00:00"}'],
        ];

        foreach ($cases as [$fittedAt, $expected]) {
            $collar = new Collar;
            $collar->fittedAt = new \DateTimeImmutable($fittedAt);

            $this->assertSame($expected, json_encode($collar));
        }
    }

    #[Test]
    public function testCoerceWithOmittedProperties(): void
    {
        /** @var Dog $model */
        $model = Conversion::coerce(Dog::class, value: ['name' => 'Bob', 'age_years' => 12]);

        $this->assertNull($model->owner);
        $this->assertNull($model->friends);
        $this->assertFalse($model->offsetExists('owner'));
        $this->assertFalse($model->offsetExists('friends'));
        $this->assertEquals('{"name":"Bob","age_years":12}', json_encode($model));
    }

    #[Test]
    public function testCoerceWithExplicitNull(): void
    {
        /** @var Dog $model */
        $model = Conversion::coerce(Dog::class, value: ['name' => 'Bob', 'age_years' => 12, 'owner' => null]);

        $this->assertNull($model->owner);
        $this->assertTrue($model->offsetExists('owner'));
        $this->assertEquals('{"name":"Bob","age_years":12,"owner":null}', json_encode($model));
    }

    #[Test]
    public function testCoerceWithOmittedConstantKeepsDefault(): void
    {
        /** @var Cat $model */
        $model = Conversion::coerce(Cat::class, value: ['name' => 'Tom']);

        $this->assertEquals('cat', $model->type);
        $this->assertTrue($model->offsetExists('type'));
        $this->assertEquals('{"type":"cat","name":"Tom"}', json_encode($model));
        $this->assertEquals('cat', Cat::fromArray(['name' => 'Tom'])->type);
    }

    #[Test]
    public function testCoerceWithOmittedNonNullablePropertyThrowsOnAccess(): void
    {
        /** @var Dog $model */
        $model = Conversion::coerce(Dog::class, value: ['age_years' => 12]);

        $this->assertEquals(12, $model->ageYears);
        $this->expectException(\Error::class);
        $this->expectExceptionMessage('must not be accessed before initialization');
        // @phpstan-ignore-next-line expr.resultUnused
        $model->name;
    }

    #[Test]
    public function testUnknownPropertyThrowsNamingTheClass(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Property 'nope' does not exist in ".Dog::class);
        // @phpstan-ignore-next-line property.notFound, expr.resultUnused
        $model->nope;
    }

    #[Test]
    public function testUnsetKeyReadsAsNullWithoutNotice(): void
    {
        $model = new Dog(name: 'Bob', ageYears: 12, owner: null);
        set_error_handler(static function (int $level, string $message): never {
            throw new \ErrorException($message, severity: $level);
        });

        try {
            $friends = $model['friends'];
        } finally {
            restore_error_handler();
        }

        $this->assertNull($friends);
    }

    #[Test]
    public function testEnumCaseReadsBackAsItsValue(): void
    {
        $stored = 'small';

        $model = new Crate;
        $model['size'] = Size::SMALL;
        $model['sizes'] = [Size::SMALL];
        $model['sizeByDog'] = ['Bob' => Size::SMALL];
        $model['limit'] = Size::SMALL;

        $expected = ['size' => $stored, 'sizes' => [$stored], 'sizeByDog' => ['Bob' => $stored], 'limit' => $stored];
        foreach ($expected as $property => $value) {
            $this->assertSame($value, $model[$property]);
        }
    }

    #[Test]
    public function testBackedEnumSelectsSameVariantAsItsValue(): void
    {
        $byEnum = ['type' => CommandType::FETCH, 'toyName' => 'ball'];
        $byValue = ['type' => 'fetch', 'toyName' => 'ball'];

        $sent = ['type' => 'fetch', 'toy_name' => 'ball'];
        foreach ([$byEnum, $byValue] as $command) {
            $this->assertEquals(
                ['command' => $sent, 'commands' => [$sent]],
                Conversion::dump(Routine::class, value: ['command' => $command, 'commands' => [$command]])
            );
        }

        $fromEnum = new Routine;
        $fromEnum['command'] = $byEnum;
        $fromValue = new Routine;
        $fromValue['command'] = $byValue;

        $this->assertInstanceOf(Fetch::class, $fromValue->command);
        $this->assertEquals($fromValue->command, $fromEnum->command);
    }

    #[Test]
    public function testNullPropertyKeepsTheUnionVariantOfItsArray(): void
    {
        $this->assertSame(
            ['commands' => [['type' => 'fetch', 'toy_name' => 'ball', 'toy_color' => null]]],
            Conversion::dump(Routine::class, value: ['commands' => [['type' => 'fetch', 'toyName' => 'ball', 'toyColor' => null]]])
        );
    }

    #[Test]
    public function testNullInAnArrayIsSentWhereTheApiTakesOne(): void
    {
        $cases = [
            'nullable property' => [
                Fetch::class,
                ['toyName' => 'ball', 'toyColor' => null],
                ['toy_name' => 'ball', 'toy_color' => null],
            ],
            'nullable property under its API name' => [
                Fetch::class,
                ['toy_name' => 'ball', 'toy_color' => null],
                ['toy_name' => 'ball', 'toy_color' => null],
            ],
            'value under its API name' => [
                Fetch::class,
                ['toy_name' => 'ball', 'toy_collar' => ['color' => null, 'serialNumber' => '7']],
                ['toy_name' => 'ball', 'toy_collar' => ['serial_number' => '7']],
            ],
            'optional property that is not nullable under its API name' => [Collar::class, ['color' => 'red', 'serial_number' => null], ['color' => 'red']],
            'optional property that is not nullable' => [Collar::class, ['color' => 'red', 'serialNumber' => null], ['color' => 'red']],
            'optional untyped property' => [Fetch::class, ['toyName' => 'ball', 'toyNotes' => null], ['toy_name' => 'ball', 'toy_notes' => null]],
            'required nullable property' => [Dog::class, ['name' => 'Rex', 'owner' => null], ['name' => 'Rex', 'owner' => null]],
            'required property that is not nullable' => [Dog::class, ['name' => null, 'ageYears' => 3], ['age_years' => 3]],
            'list' => [new ListOf('string'), ['a', null], ['a', null]],
            'map of nullable values' => [new MapOf('string', nullable: true), ['a' => null, 'b' => 'x'], ['a' => null, 'b' => 'x']],
            'map of other values' => [new MapOf('string'), ['a' => null, 'b' => 'x'], ['b' => 'x']],
            'untyped value' => ['mixed', ['a' => ['b' => null]], ['a' => ['b' => null]]],
            'map of untyped values' => [new MapOf('mixed'), ['a' => null, 'b' => ['c' => null]], ['a' => null, 'b' => ['c' => null]]],
        ];

        foreach ($cases as $name => [$type, $value, $sent]) {
            $this->assertSame($sent, Conversion::dump($type, value: $value), $name);
        }
    }

    #[Test]
    public function testReceivedObjectReadsAsAnArrayAndIsSentBackAsAnObject(): void
    {
        $json = '{"name":"k","collar":{"tag":{"a":{},"b":[],"c":[{},[]]}},"extra":{"0":{"0":1}}}';
        $kennel = Conversion::coerce(Kennel::class, value: Util::decodeJson($json));

        $this->assertInstanceOf(Kennel::class, $kennel);
        $this->assertSame(['a' => [], 'b' => [], 'c' => [[], []]], $kennel->collar['tag'] ?? null);
        $this->assertSame([[1]], $kennel['extra']);
        $this->assertSame($json, json_encode($kennel));
        $this->assertSame($json, json_encode(Conversion::dump(Kennel::class, value: $kennel->jsonSerialize())));
    }

    #[Test]
    public function testEditedValueIsSentInPlaceOfTheReceivedOne(): void
    {
        $kennel = Conversion::coerce(Kennel::class, value: Util::decodeJson('{"name":"k","kept":{},"edited":{},"removed":{}}'));

        $this->assertInstanceOf(Kennel::class, $kennel);
        $kennel['edited'] = [];
        unset($kennel['removed']);

        $this->assertSame('{"name":"k","kept":{},"edited":[]}', json_encode($kennel));
    }

    #[Test]
    public function testSendingLeavesAReferencedValueAnArray(): void
    {
        $kennel = Conversion::coerce(Kennel::class, value: Util::decodeJson('{"name":"k","extra":{}}'));

        $this->assertInstanceOf(Kennel::class, $kennel);
        $extra = &$kennel['extra'];

        $this->assertSame('{"name":"k","extra":{}}', json_encode($kennel));
        $this->assertSame([], $extra);
    }

    #[Test]
    public function testArrayLeftEmptyByANullIsSentAsAnObject(): void
    {
        foreach ([Collar::class => ['color' => null], Kennel::class => ['collar' => null]] as $type => $value) {
            $this->assertSame('{}', json_encode(Conversion::dump($type, value: $value)));
        }
        $this->assertSame('{}', json_encode(Conversion::dump(new MapOf('string'), value: ['a' => null])));
    }

    #[Test]
    public function testDiscriminatorIsReadUnderTheNameTheArrayIsKeyedBy(): void
    {
        // Without its required `miles`, only the discriminator says this is a `Walk`.
        foreach (['outing_type' => true, 'outingType' => false] as $key => $translateNames) {
            $this->assertInstanceOf(
                Walk::class,
                Conversion::coerce(Outing::class, value: [$key => 'walk'], state: new CoerceState(translateNames: $translateNames))
            );
        }

        $state = new DumpState;
        $this->assertEquals(
            ['outing_type' => 'walk'],
            Conversion::dump(Outing::class, value: ['outingType' => 'walk'], state: $state)
        );
        $this->assertSame(0, $state->branched);
    }

    #[Test]
    public function testListIsSentAsAListWhenAUnionAlsoHasAModel(): void
    {
        $union = new UnionOf([Dog::class, new ListOf(Fetch::class)]);

        $this->assertSame([['type' => 'fetch', 'toy_name' => 'ball']], Conversion::dump($union, value: [['type' => 'fetch', 'toyName' => 'ball']]));
        $this->assertSame([], Conversion::dump($union, value: []));
    }

    #[Test]
    public function testEmptyArrayIsSentAsAnObjectWhenAUnionHasOnlyModels(): void
    {
        foreach ([new UnionOf([Dog::class, Cat::class]), new UnionOf([Collar::class, Dog::class]), Collar::class] as $type) {
            $this->assertSame('{}', json_encode(Conversion::dump($type, value: [])));
        }
    }

    #[Test]
    public function testSensitivePropertyPrintsAsRedacted(): void
    {
        $chip = ['brand' => 'Acme', 'pinCode' => 'FAKE_pin'];
        $printed = ['brand' => 'Acme', 'pinCode' => 'REDACTED'];
        $underApiName = Microchip::fromArray(['brand' => 'Acme']);
        $underApiName['pin_code'] = 'FAKE_pin';

        $cases = [
            'value' => [Microchip::fromArray($chip), $printed],
            'null' => [Microchip::fromArray([...$chip, 'oldPinCode' => null]), [...$printed, 'oldPinCode' => 'REDACTED']],
            'value under its API name' => [$underApiName, ['brand' => 'Acme', 'pin_code' => 'REDACTED']],
            'value of another type' => [Microchip::fromArray([...$chip, 'pinCode' => ['FAKE_pin']]), $printed],
            'nested model' => [Shelter::fromArray(['chip' => $chip]), ['chip' => $printed]],
            'model in a list' => [Shelter::fromArray(['chips' => [$chip]]), ['chips' => [$printed]]],
            'model nested twice' => [Shelter::fromArray(['branch' => ['chip' => $chip]]), ['branch' => ['chip' => $printed]]],
        ];

        foreach ($cases as $name => [$model, $expected]) {
            ob_start();
            var_dump($model);
            $this->assertStringNotContainsString('FAKE', (string) ob_get_clean(), $name);
            $this->assertStringNotContainsString('FAKE', print_r($model, return: true), $name);
            $this->assertSame($expected, json_decode((string) $model, associative: true), $name);
        }
    }

    #[Test]
    public function testSensitivePropertyKeepsItsValueOutsideAPrint(): void
    {
        $chip = Microchip::fromArray(['brand' => 'Acme', 'pinCode' => 'FAKE_pin']);

        $this->assertSame('FAKE_pin', $chip->pinCode);
        $this->assertSame('FAKE_pin', $chip['pinCode']);
        $this->assertSame('{"brand":"Acme","pin_code":"FAKE_pin"}', json_encode($chip));
        $this->assertEquals($chip, unserialize(serialize($chip)));
        $this->assertNotEquals($chip, Microchip::fromArray(['brand' => 'Acme', 'pinCode' => 'FAKE_other_pin']));
    }

    #[Test]
    public function testPrintLeavesAReferencedPropertyAsItWas(): void
    {
        $shelter = Shelter::fromArray(['chips' => [['brand' => 'Acme', 'pinCode' => 'FAKE_pin']]]);
        $chips = &$shelter->chips;
        $chip = $chips[0] ?? null;
        $this->assertInstanceOf(Microchip::class, $chip);
        $pinCode = &$chip->pinCode;

        $this->assertStringContainsString('REDACTED', print_r($shelter, return: true));
        $this->assertSame($chip, $chips[0] ?? null);
        $this->assertSame('FAKE_pin', $pinCode);
    }

    #[Test]
    public function testBuiltInTypeNamesAreNotAskedOfTheAutoloaders(): void
    {
        $asked = [];
        $autoloader = static function (string $class) use (&$asked): void {
            $asked[] = $class;
        };
        spl_autoload_register($autoloader);

        try {
            foreach (['mixed', 'null', 'bool', 'int', 'float', 'string'] as $type) {
                Conversion::coerce($type, value: null);
                Conversion::dump($type, value: null);
            }
        } finally {
            spl_autoload_unregister($autoloader);
        }

        $this->assertSame([], $asked);
    }
}
