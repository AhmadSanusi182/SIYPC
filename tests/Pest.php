<?php

pest()->extend(Tests\TestCase::class)
    ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');

// Seed database before each test (optional kalau memang perlu)
beforeEach(function () {
    $this->seed();
});
