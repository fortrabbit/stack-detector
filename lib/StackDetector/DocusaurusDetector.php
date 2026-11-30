<?php

declare(strict_types=1);

namespace fortrabbit\StackDetector\StackDetector;

use fortrabbit\StackDetector\StackDetectorInterface;
use fortrabbit\StackDetector\Enum\StackType;

class DocusaurusDetector extends BasePackageJsonDetector implements StackDetectorInterface
{
    public const string PACKAGE_NAME = '@docusaurus/core';

    protected function packageName(): string
    {
        return self::PACKAGE_NAME;
    }

    protected function detectedStackType(): StackType
    {
        return StackType::DOCUSAURUS;
    }
}
