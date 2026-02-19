<?php

use App\Models\Site;
use App\Models\Team;

test('it has many teams', function () {
    /** @var Site $site */
    $site = Site::factory()
        ->has(Team::factory()->count(3))
        ->create();

    expect($site->teams)->toHaveCount(3)
        ->and($site->teams->first())->toBeInstanceOf(Team::class);
});

test('it automatically generates a slug from the name', function () {
    /** @var Site $site */
    $site = Site::factory()->create(['name' => 'Test Site']);
    expect($site->slug)->toBe('test-site');
});
