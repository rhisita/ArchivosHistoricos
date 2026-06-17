<?php

namespace Tests\Unit;

use Tests\TestCase;
use SisArchivos\User;
use SisArchivos\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RedirectIfAuthenticatedTest extends TestCase
{
    use RefreshDatabase;

    public function testGuestIsNotRedirected()
    {
        $middleware = new RedirectIfAuthenticated;
        $request = Request::create('/login', 'GET');

        $response = $middleware->handle($request, function ($req) {
            return response('passed', 200);
        });

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('passed', $response->getContent());
    }

    public function testAuthenticatedUserIsRedirected()
    {
        $user = factory(User::class)->create();
        $this->actingAs($user);

        $middleware = new RedirectIfAuthenticated;
        $request = Request::create('/login', 'GET');

        $response = $middleware->handle($request, function ($req) {
            return response('should not reach', 200);
        });

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertContains('/home', $response->headers->get('Location'));
    }
}
