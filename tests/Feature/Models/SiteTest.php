<?php

use App\Models\Company;
use App\Models\Site;
use App\Models\Team;

test('it has many teams', function () {
    $site = Site::factory()
        ->has(Team::factory()->count(3))
        ->create();

    expect($site->teams)->toHaveCount(3)
        ->and($site->teams->first())->toBeInstanceOf(Team::class);
});