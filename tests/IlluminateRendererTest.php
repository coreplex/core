<?php

namespace Coreplex\Core\Tests;

class IlluminateRendererTest extends BaseTest
{
    public function testRendererLoadsView(): void
    {
        $renderer = $this->illuminateRenderer();
        $view = $renderer->make('test-view', ['foo' => 'bar']);

        $this->assertIsString($view);
        $this->assertStringContainsString('hello world', $view);
    }

    public function testDynamicDataCanBePassedToViews(): void
    {
        $renderer = $this->illuminateRenderer();
        $view = $renderer->make('test-view', ['foo' => 'bar']);

        $this->assertStringContainsString('bar', $view);
    }

    public function testViewsCanBeRenderedWithoutDynamicData(): void
    {
        $renderer = $this->illuminateRenderer();
        $view = $renderer->make('.test-view');

        $this->assertIsString($view);
        $this->assertStringContainsString('hello world', $view);
    }

    public function testExceptionThrownIfViewDoesNotExist(): void
    {
        $this->expectException('Coreplex\\Core\\Exceptions\\ViewNotFoundException');

        $renderer = $this->illuminateRenderer();
        $renderer->make('foo-bar');
    }
}
