<?php

declare(strict_types=1);

namespace Iweb4u\ContaoChatBell\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Iweb4u\ContaoChatBell\ContaoChatBellBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [BundleConfig::create(ContaoChatBellBundle::class)->setLoadAfter([ContaoCoreBundle::class])];
    }
}
