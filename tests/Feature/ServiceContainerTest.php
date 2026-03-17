<?php

namespace Tests\Feature;

use App\Data\Bar;
use App\Data\Foo;
use App\Data\Person;
use App\Service\HelloService;
use App\Service\HelloServiceIndonesia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotNull;
use function PHPUnit\Framework\assertNotSame;
use function PHPUnit\Framework\assertSame;

class ServiceContainerTest extends TestCase
{
    public function testDependency()
    {

        $foo1 = $this->app->make(Foo::class); // new Foo()
        $foo2 = $this->app->make(Foo::class); // new Foo()

        assertEquals('Foo', $foo1->foo());
        assertEquals('Foo', $foo2->foo());

        assertNotSame($foo1, $foo2);
    }
    public function testBind()
    {

        // $person = $this->app->make(Person::class);

        // assertNotNull($person);

        $this->app->bind(Person::class, function ($app) {
            return new Person("Eko", "Khannedy");
        });
        //Setiap manggil make person maka akan memanggil function closure nya pakai bind
        $person1 = $this->app->make(Person::class);
        $person2 = $this->app->make(Person::class);
        assertEquals("Eko", $person1->firstName);
        assertEquals("Eko", $person2->firstName);
        assertNotSame($person1, $person2);
    }
    public function testSingleton()
    {

        // $person = $this->app->make(Person::class);

        // assertNotNull($person);

        $this->app->singleton(Person::class, function ($app) {
            return new Person("Eko", "Khannedy");
        });
        //Setiap manggil make person maka akan memanggil function closure nya pakai bind
        $person1 = $this->app->make(Person::class); // new Person("Eko","Khannedy") if not exists
        $person2 = $this->app->make(Person::class); // return existing
        assertEquals("Eko", $person1->firstName);
        assertEquals("Eko", $person2->firstName);
        assertSame($person1, $person2);
    }
    public function testInstance()
    {

        $person = new Person("Eko", "Khannedy");
        $this->app->instance(Person::class, $person);
        $person1 = $this->app->make(Person::class); // $person
        $person2 = $this->app->make(Person::class); // $person
        assertEquals("Eko", $person1->firstName);
        assertEquals("Eko", $person2->firstName);
        assertSame($person1, $person2);
    }
    public function testDependencyInjection()
    {
        $this->app->singleton(Foo::class, function ($app) {
            return new Foo();
        });

        $this->app->singleton(Bar::class, function ($app) {
            // tetap berhasil
            // tetapi ini akan membuat object lagi dan tidak singleton
            // return new Bar(new Foo());

            //maka jika ingin singleton 
            $foo = $app->make(Foo::class);
            return new Bar($foo);
        });
        $foo = $this->app->make(Foo::class);
        $bar1 = $this->app->make(Bar::class);
        $bar2 = $this->app->make(Bar::class);
        self::assertSame($foo, $bar1->foo);

        assertSame($bar1, $bar2);
    }
    public function testInterfaceToClass()
    {
        $this->app->singleton(HelloService::class, HelloServiceIndonesia::class);

        //bisa pakai closure juga
        $this->app->singleton(HelloService::class, function ($app) {
            return new HelloServiceIndonesia();
        });
        $helloService = $this->app->make(HelloService::class);
        self::assertEquals('Halo Eko', $helloService->hello('Eko'));
    }
}
