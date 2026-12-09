<?php

declare(strict_types=1);

namespace fortrabbit\StackDetector\StackDetector;

use fortrabbit\StackDetector\DirectoryCrawler\AdapterInterface;
use fortrabbit\StackDetector\DTO\Stack;
use fortrabbit\StackDetector\Enum\StackType;
use fortrabbit\StackDetector\StackDetectorInterface;

class HugoDetector implements StackDetectorInterface
{
    private const array CONFIG_FILES = ['hugo.toml', 'hugo.yaml', 'hugo.json'];
    private const string LEGACY_CONFIG_FILE = 'config.toml';
    private const array LEGACY_CONFIG_NEIGHBOURS = ['themes', 'content'];

    public function __construct(private readonly AdapterInterface $adapter)
    {
    }

    public function getStack(string $baseUri, ?string $subDirectory): ?Stack
    {
        $rootEntries = $this->adapter->listFilesInDirectory($baseUri, $subDirectory);

        if ([] !== array_intersect(self::CONFIG_FILES, $rootEntries) || $this->hasLegacyConfig($rootEntries)) {
            return new Stack(StackType::HUGO, null);
        }

        return null;
    }

    /** @param array<int, string|null> $rootEntries */
    private function hasLegacyConfig(array $rootEntries): bool
    {
        return in_array(self::LEGACY_CONFIG_FILE, $rootEntries, true)
            && [] !== array_intersect(self::LEGACY_CONFIG_NEIGHBOURS, $rootEntries);
    }
}
