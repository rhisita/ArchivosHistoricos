<?php

namespace Tests\Unit;

use Tests\TestCase;
use SisArchivos\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function testFillableAttributes()
    {
        $user = new User;
        $this->assertEquals(['name', 'email', 'password'], $user->getFillable());
    }

    public function testHiddenAttributes()
    {
        $user = new User;
        $this->assertEquals(['password', 'remember_token'], $user->getHidden());
    }

    public function testCreateUser()
    {
        $user = factory(User::class)->create();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
    }

    public function testHiddenFieldsNotInArray()
    {
        $user = factory(User::class)->create();
        $array = $user->toArray();

        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayNotHasKey('remember_token', $array);
    }

    public function testUserHasNotifiableTrait()
    {
        $this->assertContains(
            'Illuminate\Notifications\Notifiable',
            class_uses(User::class)
        );
    }

    public function testMassAssignment()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('secret'),
        ]);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
    }

    public function testUpdateUser()
    {
        $user = factory(User::class)->create();
        $user->name = 'Updated Name';
        $user->save();

        $fresh = User::find($user->id);
        $this->assertEquals('Updated Name', $fresh->name);
    }

    public function testDeleteUser()
    {
        $user = factory(User::class)->create();
        $id = $user->id;
        $user->delete();

        $this->assertDatabaseMissing('users', ['id' => $id]);
    }
}
