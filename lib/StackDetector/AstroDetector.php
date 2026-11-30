<?php

declare(strict_types=1);

namespace fortrabbit\StackDetector\StackDetector;

use fortrabbit\StackDetector\DTO\Stack;
use fortrabbit\StackDetector\StackDetectorInterface;
use fortrabbit\StackDetector\Enum\StackType;

class AstroDetector extends BasePackageJsonDetector implements StackDetectorInterface
{
    public const string PACKAGE_NAME = 'astro';

    /** @var string[] */
    private const array SSR_ADAPTER_PACKAGES = [
        '@astrojs/node',
        '@astrojs/vercel',
        '@astrojs/netlify',
        '@astrojs/cloudflare',
    ];

    protected function packageName(): string
    {
        return self::PACKAGE_NAME;
    }

    protected function detectedStackType(): StackType
    {
        return StackType::ASTRO;
    }

    public function getStack(string $baseUri, ?string $subDirectory): ?Stack
    {
        if ($this->hasAnyPackage($baseUri, $subDirectory, self::SSR_ADAPTER_PACKAGES)) {
            return null;
        }

        return parent::getStack($baseUri, $subDirectory);
    }
}
