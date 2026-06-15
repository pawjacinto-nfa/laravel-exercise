<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The portfolio pages are available.
     */
    public function test_portfolio_pages_return_successful_responses(): void
    {
        $pages = [
            '/' => 'Welcome to My Portfolio',
            '/about' => 'About Me',
            '/portfolio' => 'Portfolio',
            '/skills' => 'Skills',
            '/contact' => 'Contact',
        ];

        foreach ($pages as $url => $text) {
            $this->get($url)
                ->assertStatus(200)
                ->assertSee($text);
        }
    }
}
