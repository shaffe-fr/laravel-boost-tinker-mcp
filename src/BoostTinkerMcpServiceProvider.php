<?php

declare(strict_types=1);

namespace Shaffe\LaravelBoostTinkerMcp;

use Illuminate\Support\ServiceProvider;

class BoostTinkerMcpServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Register the Tinker tool with Boost's include list
        $existing = config('boost.mcp.tools.include', []);

        config()->set('boost.mcp.tools.include', array_merge($existing, [
            Tools\Tinker::class,
        ]));
    }
}
