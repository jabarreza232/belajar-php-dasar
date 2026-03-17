<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HelloControllerTest extends TestCase
{
    public function testHello()
    {
        $this->get('/controller/hello/Eko')
            ->assertSeeText('Halo Eko');
    }
    public function testRequest()
    {
        //path
        $this->get('/controller/hello/request', [
            "Accept" => "plain/text"
        ])->assertSeeText("controller/hello/request") // url
            ->assertSeeText("http://localhost/controller/hello/request")//full url
            ->assertSeeText("GET")//method
            ->assertSeeText("plain/text"); // Header
    }
}
