<?php

use App\Enums\CompanyStatus;
use App\Models\Company;
use App\Models\Site;
use App\Models\Team;

test('it has many sites', function () {
    /** @var Company $company */
    $company = Company::factory()
        ->has(Site::factory()->count(3))
        ->create();

    expect($company->sites)->toHaveCount(3)
        ->and($company->sites->first())->toBeInstanceOf(Site::class);
});

test('it has many teams', function () {
    /** @var Company $company */
    $company = Company::factory()
        ->has(Team::factory()->count(2))
        ->create();

    expect($company->teams)->toHaveCount(2)
        ->and($company->teams->first())->toBeInstanceOf(Team::class);
});

test('it supports soft deletes', function () {
    /** @var Company $company */
    $company = Company::factory()->create();

    $company->delete();

    expect($company->trashed())->toBeTrue();
});

test('it casts status to CompanyStatus enum', function () {
    /** @var Company $company */
    $company = Company::factory()->create(['status' => CompanyStatus::SUSPENDED]);

    expect($company->status)->toBeInstanceOf(CompanyStatus::class)
        ->and($company->status)->toBe(CompanyStatus::SUSPENDED);
});

test('it automatically generates a slug from the name', function () {
    /** @var Company $company */
    $company = Company::factory()->create(['name' => 'Global Tech Solutions']);
    expect($company->slug)->toBe('global-tech-solutions');
});
