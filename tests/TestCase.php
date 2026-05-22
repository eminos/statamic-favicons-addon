<?php

namespace Eminos\StatamicFavicons\Tests;

use Eminos\StatamicFavicons\ServiceProvider;
use Statamic\Testing\AddonTestCase;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = ServiceProvider::class;
}
