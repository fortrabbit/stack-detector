<?php

declare(strict_types=1);

namespace fortrabbit\StackDetector\StackDetector;

use fortrabbit\StackDetector\Composer\ComposerConfigProvider;
use fortrabbit\StackDetector\DTO\Enum\ComposerConfigType;
use fortrabbit\StackDetector\DTO\Stack;
use fortrabbit\StackDetector\Node\PackageJsonProvider;
use fortrabbit\StackDetector\StackDetectorInterface;
use fortrabbit\StackDetector\Enum\StackType;

class ViteDetector extends BasePackageJsonDetector implements StackDetectorInterface
{
    /** @var string[] */
    private const array STATIC_SITE_GENERATOR_PACKAGES = [
        AstroDetector::PACKAGE_NAME,
        EleventyDetector::PACKAGE_NAME,
        DocusaurusDetector::PACKAGE_NAME,
        VitePressDetector::PACKAGE_NAME,
    ];

    /** @var string[] */
    private const array SSR_FRAMEWORK_PACKAGES = [
        'nuxt',
        'next',
        '@sveltejs/kit',
        '@remix-run/dev',
        '@react-router/dev',
        '@solidjs/start',
    ];

    public function __construct(
        PackageJsonProvider $packageJsonProvider,
        private readonly ComposerConfigProvider $composerConfigProvider,
    ) {
        parent::__construct($packageJsonProvider);
    }

    protected function packageName(): string
    {
        return 'vite';
    }

    protected function detectedStackType(): StackType
    {
        return StackType::VITE;
    }

    public function getStack(string $baseUri, ?string $subDirectory): ?Stack
    {
        if (null !== $this->composerConfigProvider->getComposerConfig(ComposerConfigType::JSON, $baseUri, $subDirectory)) {
            return null;
        }

        if ($this->hasAnyPackage($baseUri, $subDirectory, self::STATIC_SITE_GENERATOR_PACKAGES)) {
            return null;
        }

        if ($this->hasAnyPackage($baseUri, $subDirectory, self::SSR_FRAMEWORK_PACKAGES)) {
            return null;
        }

        return parent::getStack($baseUri, $subDirectory);
    }
}
