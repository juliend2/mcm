<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Julien\Mcm\Content;

final class ContentTest extends TestCase
{

  public function testContent(): void 
  {
    $c = new Content();
    $this->assertEquals('Hello', $c->getTitle());
  }

  public function testCanBeCreatedFromValidEmail(): void
  {
    $string = '2';

    $this->assertEquals($string, '2');
  }

}
