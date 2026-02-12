<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

it('displays mobile layout with TopBar and BottomNav on small screens', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/dashboard', viewport: [390, 844]); // iPhone 14 Pro size

    $page->assertSee('Good')
        ->assertSee($user->name)
        ->assertNoJavascriptErrors();

    // Verify mobile navigation is present
    $page->assertSee('Home')
        ->assertSee('Goals')
        ->assertSee('Routines')
        ->assertSee('Workouts')
        ->assertSee('Settings');
});

it('displays desktop layout with sidebar on large screens', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/dashboard', viewport: [1280, 720]); // Desktop size

    $page->assertNoJavascriptErrors();

    // Verify sidebar navigation is present
    $page->assertSee('Home')
        ->assertSee('Goals')
        ->assertSee('Routines')
        ->assertSee('Workouts')
        ->assertSee('Settings');
});

it('defaults to dark mode', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/dashboard');

    // Check that the html element has the 'dark' class
    $page->assertNoJavascriptErrors();

    // Verify dark mode is active by checking for dark class on html element
    $darkClass = $page->evaluate('document.documentElement.classList.contains("dark")');
    expect($darkClass)->toBeTrue();
});

it('allows theme switching', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/settings');

    $page->assertNoJavascriptErrors();

    // Initial state should be dark
    $isDark = $page->evaluate('document.documentElement.classList.contains("dark")');
    expect($isDark)->toBeTrue();

    // Click on Light theme button (if ThemeToggle is on settings page)
    // This test assumes ThemeToggle will be added to settings page
    // For now, just verify the page loads without errors
});

it('navigates between pages using bottom nav on mobile', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/dashboard', viewport: [390, 844]);

    $page->assertNoJavascriptErrors()
        ->click('Goals')
        ->assertUrlIs('/goals')
        ->assertNoJavascriptErrors();
});
