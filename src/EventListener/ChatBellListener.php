<?php

declare(strict_types=1);

namespace Iweb4u\ContaoChatBell\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\LayoutModel;
use Contao\PageModel;
use Contao\PageRegular;

/**
 * Adds the ChatBell loader to every page of a website whose root page carries a chat key
 * (Site structure → root page → “ChatBell live chat”). The loader takes the language from <html lang>.
 *
 * Classic page layouts call the generatePage hook; the modern layouts (Contao 5.5 and later) dispatch a
 * LayoutEvent instead (ChatBellLayoutListener). Both end up here, and the script is added only once.
 */
#[AsHook('generatePage')]
class ChatBellListener
{
    public function __invoke(PageModel $pageModel, LayoutModel $layout, PageRegular $pageRegular): void
    {
        self::addScript($pageModel);
    }

    public static function addScript(PageModel $pageModel): void
    {
        $root = $pageModel->rootId ? PageModel::findByPk($pageModel->rootId) : null;
        $key = strtolower(trim((string) ($root?->chatbellKey ?? '')));

        if (1 !== preg_match('/^[0-9a-f]{24}$/', $key)) {
            return;
        }

        $tag = '<script src="https://webcheck-pro.ch/chat.js?id='.$key.'" async></script>';

        if (!\in_array($tag, $GLOBALS['TL_BODY'] ?? [], true)) {
            $GLOBALS['TL_BODY'][] = $tag;
        }
    }
}
