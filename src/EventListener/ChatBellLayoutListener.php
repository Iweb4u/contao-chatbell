<?php

declare(strict_types=1);

namespace Iweb4u\ContaoChatBell\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Modern page layouts (Contao 5.5 and later) render the end of the body from $GLOBALS['TL_BODY'] but do not call
 * the generatePage hook. The event class is named as a string, so the bundle still loads on Contao 5.3.
 */
#[AsEventListener('Contao\CoreBundle\Event\LayoutEvent')]
class ChatBellLayoutListener
{
    public function __invoke(object $event): void
    {
        if (method_exists($event, 'getPage')) {
            ChatBellListener::addScript($event->getPage());
        }
    }
}
