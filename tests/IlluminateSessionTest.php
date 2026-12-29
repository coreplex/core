<?php

namespace Coreplex\Core\Tests;

use Illuminate\Session\Store;
use Symfony\Component\HttpFoundation\Session\Storage\Handler\NullSessionHandler;

class IlluminateSessionTest extends BaseTest
{
    public function testSessionHasValue(): void
    {
        $session = $this->illuminateSession();
        $session->put('foo', 'bar');

        $this->assertEquals(true, $session->has('foo'));
    }

    public function testValueCanBeRetrievedFromSession(): void
    {
        $session = $this->illuminateSession();
        $session->put('foo', 'bar');

        $this->assertEquals('bar', $session->get('foo'));
    }

    public function testValueCanBeStoredInSession(): void
    {
        $session = $this->illuminateSession();
        $session->put('foo', 'bar');

        $this->assertEquals(true, $session->has('foo'));
    }

    public function testValueCanBeRemovedFromSession(): void
    {
        $session = $this->illuminateSession();
        $session->put('foo', 'bar');
        $session->forget('foo');

        $this->assertEquals(false, $session->has('foo'));
    }

    public function testValueCanBeFlashedToSession(): void
    {
        $store = new Store($this->config()['session']['key'], new NullSessionHandler);
        $session = $this->illuminateSession($store);
        $session->flash('foo', 'bar');

        $store->ageFlashData();
        $this->assertSame('bar', $session->get('foo'));

        $store->ageFlashData();
        $this->assertFalse($session->has('foo'));
    }
}
