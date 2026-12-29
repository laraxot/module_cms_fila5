<?php

declare(strict_types=1);
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

// Dove porta la radice lo decide il progetto (qui il pannello, altrove `/{locale}`): deve essere un ingresso che risponde.
it('GET / redirects a guest to an entry page that answers', function (): void {
    $target = $this->get('/')->assertRedirect()->headers->get('Location');
    expect($target)->toBeString()->not->toBe(url('/'));

    $this->get((string) $target)->assertOk();
});
