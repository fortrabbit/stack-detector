<?php

declare(strict_types=1);

namespace fortrabbit\Tests\StackDetector\Unit;

use fortrabbit\StackDetector\Detector;
use fortrabbit\StackDetector\DTO\Composer\PackageVersion;
use fortrabbit\StackDetector\Factory\FilesystemDetectorFactory;
use fortrabbit\StackDetector\Enum\NodePackageManagerType;
use fortrabbit\StackDetector\Enum\StackType;
use PHPUnit\Framework\TestCase;

class DetectorTest extends TestCase
{
    private Detector $sut;

    public function setUp(): void
    {
        $factory = new FilesystemDetectorFactory();
        $this->sut = $factory->create();
    }

    /**
     * @test
     */
    public function it_detects_no_node_version(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/no-version')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertNull($fullConfig->nodeConfiguration->version);
    }

    /**
     * @test
     */
    public function it_detects_node_version_from_nvmrc(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/nvmrc')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame('13.0.1', $fullConfig->nodeConfiguration->version);
    }

    /**
     * @test
     */
    public function it_detects_node_version_from_commented_nvmrc(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/nvmrc-commented')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(null, $fullConfig->nodeConfiguration->version);
    }

    /**
     * @test
     */
    public function it_detects_node_version_from_node_version_file(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/node-version')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame('13.0.1', $fullConfig->nodeConfiguration->version);
    }

    /**
     * @test
     */
    public function it_detects_no_node_version_from_commented_node_version_file(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/node-version-commented')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(null, $fullConfig->nodeConfiguration->version);
    }

    /**
     * @test
     */
    public function it_detects_requirements_from_package_json(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/package-json-requirements')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame('>=18 <20', $fullConfig->nodeConfiguration->requirements);
    }

    /**
     * @test
     */
    public function it_detects_no_node_configuration(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/empty')
        );

        $this->assertNotNull($fullConfig);

        $this->assertNull($fullConfig->nodeConfiguration);
    }

    /** @test */
    public function it_returns_package_json_content_if_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/full-package-json')
        );

        $this->assertNotNull($fullConfig);
        $this->assertIsArray($fullConfig->nodeConfiguration->packageJsonContent);
        $this->assertCount(6, array_keys($fullConfig->nodeConfiguration->packageJsonContent));
        $this->assertSame(
            [
                'private',
                'type',
                'scripts',
                'dependencies',
                'optionalDependencies',
                'devDependencies',
            ],
            array_keys($fullConfig->nodeConfiguration->packageJsonContent)
        );

        $this->assertCount(
            8,
            $fullConfig->nodeConfiguration->packageJsonContent['dependencies']
        );
    }

    /**
     * @test
     */
    public function it_detects_npm(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/npm-lock')
        );
        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(
            NodePackageManagerType::NPM,
            $fullConfig->nodeConfiguration->packageManager
        );
    }

    /**
     * @test
     */
    public function it_tells_whether_the_repository_has_a_lock_file(): void
    {
        $locked = $this->sut->getFullConfiguration(sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/npm-lock'));
        $unlocked = $this->sut->getFullConfiguration(sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/full-package-json'));

        $this->assertTrue($locked?->nodeConfiguration?->hasLockFile);
        $this->assertFalse($unlocked?->nodeConfiguration?->hasLockFile);
        $this->assertSame(NodePackageManagerType::NPM, $unlocked->nodeConfiguration->packageManager);
    }

    /**
     * @test
     */
    public function it_detects_pnpm(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/pnpm-lock')
        );
        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(
            NodePackageManagerType::PNPM,
            $fullConfig->nodeConfiguration->packageManager
        );
    }

    /**
     * @test
     */
    public function it_detects_bun(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/bun-lock')
        );
        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(
            NodePackageManagerType::BUN,
            $fullConfig->nodeConfiguration->packageManager
        );
    }

    /**
     * @test
     */
    public function it_detects_yarn(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/yarn')
        );
        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(
            NodePackageManagerType::YARN,
            $fullConfig->nodeConfiguration->packageManager
        );
    }

    /**
     * @test
     */
    public function it_detects_yarn_berry(): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'node-configuration/yarn-berry')
        );
        $this->assertNotNull($fullConfig);

        $this->assertNotNull($fullConfig->nodeConfiguration);
        $this->assertSame(
            NodePackageManagerType::YARN_BERRY,
            $fullConfig->nodeConfiguration->packageManager
        );
    }

    /**
     * @test
     *
     * @dataProvider packagesDataProvider
     */
    public function it_detects_stack(string $fixtureFolder, ?string $expectedVersion, StackType $expectedType): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/php-stack/%s', __DIR__, $fixtureFolder)
        );

        $this->assertNotNull($fullConfig);

        $stack = $fullConfig->stack;
        $this->assertNotNull($stack);
        $this->assertSame($expectedType, $stack->type);
        $this->assertSame($expectedVersion, $stack->version);
    }

    /**
     * @test
     *
     * @dataProvider staticStackDataProvider
     */
    public function it_detects_static_stack(string $fixtureFolder, ?string $expectedVersion, StackType $expectedType): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/static-stack/%s', __DIR__, $fixtureFolder)
        );

        $stack = $fullConfig->stack;
        $this->assertNotNull($stack);
        $this->assertSame($expectedType, $stack->type);
        $this->assertSame($expectedVersion, $stack->version);
    }

    /**
     * @test
     *
     * @dataProvider noStaticStackDataProvider
     */
    public function it_detects_no_stack_for_non_static_node_apps(string $fixtureFolder): void
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/static-stack/%s', __DIR__, $fixtureFolder)
        );

        $this->assertNull($fullConfig->stack);
    }

    public static function staticStackDataProvider(): array
    {
        return [
            'Hyde 2' => ['hyde/2', '2', StackType::HYDE],
            'Jigsaw 1' => ['jigsaw/1', '1', StackType::JIGSAW],
            'Astro 7' => ['astro/7', '7.4', StackType::ASTRO],
            'Eleventy 3' => ['eleventy/3', '3.1', StackType::ELEVENTY],
            'Hugo new site' => ['hugo/new-site', null, StackType::HUGO],
            'Hugo with a YAML config' => ['hugo/yaml-config', null, StackType::HUGO],
            'Hugo with a legacy config.toml next to themes' => ['hugo/legacy-config', null, StackType::HUGO],
            'Docusaurus 3' => ['docusaurus/3', '3.10.2', StackType::DOCUSAURUS],
            'VitePress 1' => ['vitepress/1', '1.6', StackType::VITEPRESS],
            'Vite with React' => ['vite/react', '8.4', StackType::VITE],
            'Craft CMS with Vite for its assets' => ['craft-cms-with-vite', '4.4', StackType::CRAFT_CMS],
        ];
    }

    public static function noStaticStackDataProvider(): array
    {
        return [
            'Astro with the Node SSR adapter' => ['astro/ssr-node'],
            'SvelteKit on Vite' => ['vite/sveltekit'],
            'Generic PHP app with Vite for its assets' => ['php-with-vite'],
            'config.toml without a themes or content folder' => ['config-toml-only'],
        ];
    }

    /**
     * @test
     *
     * @dataProvider npmRequirementDataProvider
     */
    public function it_parses_npm_requirements_without_throwing(string $requirement, ?string $expectedVersion): void
    {
        $this->assertSame($expectedVersion, new PackageVersion($requirement, null)->getVersion());
    }

    public static function npmRequirementDataProvider(): array
    {
        return [
            'caret' => ['^5.2.0', '5.2'],
            'tilde' => ['~3.1.4', '3.1'],
            'exact' => ['5.0.0', '5.0.0'],
            'latest' => ['latest', null],
            'star' => ['*', null],
            'workspace protocol' => ['workspace:*', null],
        ];
    }

    /** @test */
    public function it_detects_config_platform_php_version()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/platform-config')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame('8.4.3', $fullConfig->phpConfiguration->phpVersion->version);
    }

    /** @test */
    public function it_detects_no_php_version_if_config_platform_is_not_present()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/php-requirements')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame(null, $fullConfig->phpConfiguration->phpVersion->version);
    }

    /** @test */
    public function it_detects_php_requirements()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/php-requirements')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame(
            '>=7.4|^8.0|^8.1|^8.2',
            $fullConfig->phpConfiguration->phpVersion->requirements
        );
    }

    /** @test */
    public function it_detects_no_php_requirements_if_not_present()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/platform-config')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame(null, $fullConfig->phpConfiguration->phpVersion->requirements);
    }

    /** @test */
    public function it_detects_both_config_platform_version_and_requirements()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/php-requirements-and-platform-config')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame('8.4.3', $fullConfig->phpConfiguration->phpVersion->version);
        $this->assertSame(
            '>=7.4|^8.0|^8.1|^8.2',
            $fullConfig->phpConfiguration->phpVersion->requirements
        );
    }

    /** @test */
    public function it_returns_null_for_php_version_dto_if_no_information_is_available()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/empty')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertNull($fullConfig->phpConfiguration->phpVersion);
    }

    /** @test */
    public function it_detects_extensions_if_in_require()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/php-extensions')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame(
            ['json', 'mbstring', 'curl'],
            $fullConfig->phpConfiguration->requiredExtensions
        );
    }

    /** @test */
    public function it_detects_no_extension_if_not_in_require()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/no-platform-config')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertSame([], $fullConfig->phpConfiguration->requiredExtensions);
    }

    /** @test */
    public function it_returns_null_if_no_composer_json_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/no-composer-config')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertNull($fullConfig->phpConfiguration->composerJsonContent);
    }

    /** @test */
    public function it_returns_composer_json_content_if_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'composer-config/composer-json')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertIsArray($fullConfig->phpConfiguration->composerJsonContent);
        $this->assertCount(13, array_keys($fullConfig->phpConfiguration->composerJsonContent));
        $this->assertSame(
            [
                'type',
                'license',
                'minimum-stability',
                'prefer-stable',
                'require',
                'require-dev',
                'config',
                'autoload',
                'autoload-dev',
                'replace',
                'scripts',
                'conflict',
                'extra',
            ],
            array_keys($fullConfig->phpConfiguration->composerJsonContent)
        );
    }

    /** @test */
    public function it_returns_null_if_no_composer_lock_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'php-config/detector/no-composer-config')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertNull($fullConfig->phpConfiguration->composerLockContent);
    }

    /** @test */
    public function it_returns_composer_lock_content_if_both_composer_config_files_are_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'composer-config/composer-both')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertIsArray($fullConfig->phpConfiguration->composerLockContent);
        $this->assertCount(11, array_keys($fullConfig->phpConfiguration->composerLockContent));
        $this->assertSame(
            [
                '_readme',
                'content-hash',
                'packages',
                'aliases',
                'minimum-stability',
                'stability-flags',
                'prefer-stable',
                'prefer-lowest',
                'platform',
                'platform-dev',
                'plugin-api-version',
            ],
            array_keys($fullConfig->phpConfiguration->composerLockContent)
        );

        $this->assertCount(
            3,
            $fullConfig->phpConfiguration->composerLockContent['packages']
        );
    }

    /** @test */
    public function it_returns_no_exact_installed_dependencies_if_no_composer_lock_is_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'composer-config/composer-json')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertIsArray(
            $fullConfig->phpConfiguration->getExactInstalledDependencies()
        );
        $this->assertCount(
            0,
            $fullConfig->phpConfiguration->getExactInstalledDependencies()
        );
    }

    /** @test */
    public function it_returns_exact_installed_dependencies_if_composer_lock_is_found()
    {
        $fullConfig = $this->sut->getFullConfiguration(
            sprintf('%s/../fixtures/%s', __DIR__, 'composer-config/composer-both')
        );

        $this->assertNotNull($fullConfig);
        $this->assertNotNull($fullConfig->phpConfiguration);
        $this->assertIsArray(
            $fullConfig->phpConfiguration->getExactInstalledDependencies()
        );
        $this->assertCount(
            3,
            $fullConfig->phpConfiguration->getExactInstalledDependencies()
        );
        $this->assertSame(
            [
                'someframework/foo' => 'v2.4.1',
                'symfony/config' => 'v6.3.2',
                'symfony/framework-bundle' => 'v6.3.5',
            ],
            $fullConfig->phpConfiguration->getExactInstalledDependencies()
        );
    }

    public static function packagesDataProvider(): array
    {
        return [
            'Symfony 2' => ['symfony/2', '2.3', StackType::SYMFONY],
            'Symfony 3' => ['symfony/3', '3.4', StackType::SYMFONY],
            'Symfony 4' => ['symfony/4', '4', StackType::SYMFONY],
            'Symfony 5' => ['symfony/5', '5.0', StackType::SYMFONY],
            'Symfony 6' => ['symfony/6', '6.3', StackType::SYMFONY],
            'Symfony unknown version' => ['symfony/unknown', null, StackType::SYMFONY],

            'Laravel *' => ['laravel/star', null, StackType::LARAVEL],
            'Laravel 5' => ['laravel/5', '5.2', StackType::LARAVEL],
            'Laravel 6' => ['laravel/6', '6', StackType::LARAVEL],
            'Laravel 7' => ['laravel/7', '7', StackType::LARAVEL],
            'Laravel 8' => ['laravel/8', '8', StackType::LARAVEL],
            'Laravel 9' => ['laravel/9', '9.8.3', StackType::LARAVEL],
            'Laravel 10' => ['laravel/10', '10', StackType::LARAVEL],
            'Laravel unknown version' => ['laravel/unknown', null, StackType::LARAVEL],

            'Bolt CMS 5' => ['bolt_cms/5', '5', StackType::BOLT_CMS],
            'Bolt CMS 6 with Symfony in composer.lock' => ['bolt_cms/6-locked', '6.1.10', StackType::BOLT_CMS],

            'Filament 5 with Laravel in composer.lock' => ['filament/5-locked', '5.12.3', StackType::FILAMENT],
            'Lunar 1 with Filament and Laravel in composer.lock' => ['lunar/1-locked', '1.0.0', StackType::LUNAR],

            'Cake PHP 5' => ['cakephp/5', '5.1', StackType::CAKE_PHP],

            'Codeigniter 4' => ['codeigniter/4', '4', StackType::CODEIGNITER],

            'Drupal 11' => ['drupal/11', '11', StackType::DRUPAL],

            'Grav CMS 2' => ['grav_cms/2', '2', StackType::GRAV_CMS],

            'Kirby CMS 5' => ['kirby_cms/5', '5', StackType::KIRBY_CMS],

            'Leaf 3' => ['leaf/3', '3', StackType::LEAF_PHP],

            'Lunar 1' => ['lunar/1', '1', StackType::LUNAR],

            'Magento 2' => ['magento/2', '2.4.8', StackType::MAGENTO],

            'October CMS 4' => ['october_cms/4', '4', StackType::OCTOBER_CMS],

            'Shopware 6' => ['shopware/6', '6.7.0', StackType::SHOPWARE],
            'Shopware 6 with Symfony in composer.lock' => ['shopware/6-locked', '6.7.3.1', StackType::SHOPWARE],

            'Sylius 2' => ['sylius/2', '2.1', StackType::SYLIUS],
            'Sylius 2 with Symfony in composer.lock' => ['sylius/2-locked', '2.1.6', StackType::SYLIUS],

            'Twill 3' => ['twill/3', '3', StackType::TWILL],

            'Typo 3 13' => ['typo3_cms/13', '13', StackType::TYPO3_CMS],

            'Winter CMS 1' => ['winter_cms/1', '1.2', StackType::WINTER_CMS],

            'Wordpress 1' => ['wordpress/1', '1.0.2', StackType::WORDPRESS],
            'Wordpress 2' => ['wordpress/2', '2.0.11', StackType::WORDPRESS],
            'Wordpress 3' => ['wordpress/3', '3.0.6', StackType::WORDPRESS],
            'Wordpress 4' => ['wordpress/4', '4.0.38', StackType::WORDPRESS],
            'Wordpress 5' => ['wordpress/5', '5.0.20', StackType::WORDPRESS],
            'Wordpress 6' => ['wordpress/6', '6.3.2', StackType::WORDPRESS],

            'Craft CMS 3' => ['craft_cms/3', '3.6', StackType::CRAFT_CMS],
            'Craft CMS 4' => ['craft_cms/4', '4.4', StackType::CRAFT_CMS],
            'Craft CMS 6 (Laravel based)' => ['craft_cms/6', '6.0', StackType::CRAFT_CMS],
            'Craft CMS unknown version' => ['craft_cms/unknown', null, StackType::CRAFT_CMS],

            'Statamic 4' => ['statamic/4', '4', StackType::STATAMIC],
            'Statamic 6' => ['statamic/6', '6', StackType::STATAMIC],
            'Statamic unknown version' => ['statamic/unknown', null, StackType::STATAMIC],

            'Composer lock test' => ['symfony-in-composer-lock', '6.3.5', StackType::SYMFONY],
        ];
    }
}
