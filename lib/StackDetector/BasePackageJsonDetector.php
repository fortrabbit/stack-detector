<?php

declare(strict_types=1);

namespace fortrabbit\StackDetector\StackDetector;

use fortrabbit\StackDetector\DTO\Composer\PackageVersion;
use fortrabbit\StackDetector\DTO\Stack;
use fortrabbit\StackDetector\Enum\StackType;
use fortrabbit\StackDetector\Node\PackageJsonProvider;

abstract class BasePackageJsonDetector
{
    public function __construct(protected readonly PackageJsonProvider $packageJsonProvider)
    {
    }

    abstract protected function packageName(): string;

    abstract protected function detectedStackType(): StackType;

    public function getStack(string $baseUri, ?string $subDirectory): ?Stack
    {
        $requirement = $this->getRequirement($baseUri, $subDirectory, $this->packageName());

        if (null === $requirement) {
            return null;
        }

        return new Stack(
            $this->detectedStackType(),
            new PackageVersion($requirement, null)->getVersion(),
        );
    }

    /**
     * @param string[] $packageNames
     */
    protected function hasAnyPackage(string $baseUri, ?string $subDirectory, array $packageNames): bool
    {
        foreach ($packageNames as $packageName) {
            if (null !== $this->getRequirement($baseUri, $subDirectory, $packageName)) {
                return true;
            }
        }

        return false;
    }

    private function getRequirement(string $baseUri, ?string $subDirectory, string $packageName): ?string
    {
        $packageJson = $this->packageJsonProvider->getPackageJsonConfig($baseUri, $subDirectory);

        if (null === $packageJson) {
            return null;
        }

        foreach (['dependencies', 'devDependencies'] as $section) {
            $requirement = $packageJson[$section][$packageName] ?? null;

            if (is_string($requirement)) {
                return $requirement;
            }
        }

        return null;
    }
}
