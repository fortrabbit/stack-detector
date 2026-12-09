<?php

declare(strict_types=1);

namespace fortrabbit\StackDetector\Enum;

enum StackType: string
{
    case ASTRO = 'astro';
    case BOLT_CMS = 'bolt-cms';
    case CAKE_PHP = 'cakephp';
    case CODEIGNITER = 'codeigniter';
    case CRAFT_CMS = 'craft-cms';
    case DOCUSAURUS = 'docusaurus';
    case DRUPAL = 'drupal';
    case ELEVENTY = 'eleventy';
    case FILAMENT = 'filament';
    case GRAV_CMS = 'grav-cms';
    case HUGO = 'hugo';
    case HYDE = 'hyde';
    case JIGSAW = 'jigsaw';
    case KIRBY_CMS = 'kirby-cms';
    case LARAVEL = 'laravel';
    case LEAF_PHP = 'leaf';
    case LUNAR = 'lunar';
    case MAGENTO = 'magento';
    case OCTOBER_CMS = 'october-cms';
    case SHOPWARE = 'shopware';
    case STATAMIC = 'statamic';
    case SYLIUS = 'sylius';
    case SYMFONY = 'symfony';
    case TEMPEST = 'tempest';
    case TWILL = 'twill';
    case TYPO3_CMS = 'typo3-cms';
    case VITE = 'vite';
    case VITEPRESS = 'vitepress';
    case WINTER_CMS = 'winter-cms';
    case WORDPRESS = 'wordpress';
}
