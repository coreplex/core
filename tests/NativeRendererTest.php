<?php

namespace Coreplex\Core\Tests;

class NativeRendererTest extends BaseTest
{
    public function testRendererLoadsView(): void
    {
        $renderer = $this->renderer();
        $view = $renderer->make(__DIR__.'/test-view.php', ['foo' => 'bar']);

        $this->assertIsString($view);
        $this->assertStringContainsString('hello world', $view);
    }

    public function testDynamicDataCanBePassedToViews(): void
    {
        $renderer = $this->renderer();
        $view = $renderer->make(__DIR__.'/test-view.php', ['foo' => 'bar']);

        $this->assertStringContainsString('bar', $view);
    }

    public function testViewsCanBeRenderedWithoutDynamicData(): void
    {
        $renderer = $this->renderer();
        $view = $renderer->make(__DIR__.'/test-view.php');

        $this->assertIsString($view);
        $this->assertStringContainsString('hello world', $view);
    }

    public function testExceptionThrownIfViewDoesNotExist(): void
    {
        $this->expectException('Coreplex\\Core\\Exceptions\\ViewNotFoundException');

        $renderer = $this->renderer();
        $renderer->make(__DIR__.'/foo-bar.php');
    }
}
