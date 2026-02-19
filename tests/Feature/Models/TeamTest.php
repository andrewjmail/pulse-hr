<?php

use App\Models\Company;
use App\Models\Site;
use App\Models\Team;

test('it belongs to a company', function () {
    /** @var Team $team */
    $team = Team::factory()
        ->for(Company::factory()->create())
        ->create();

    expect($team->company)->toBeInstanceOf(Company::class);
});

test('it belongs to a site', function () {
    /** @var Team $team */
    $team = Team::factory()
        ->for(Site::factory()->create())
        ->create();

    expect($team->site)->toBeInstanceOf(Site::class);
});
