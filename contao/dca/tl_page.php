<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_page']['fields']['chatbellKey'] = [
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 24, 'minlength' => 24, 'rgxp' => 'alnum', 'nospace' => true, 'tl_class' => 'w50'],
    'sql' => "varchar(24) NOT NULL default ''",
];

PaletteManipulator::create()
    ->addLegend('chatbell_legend', 'global_legend', PaletteManipulator::POSITION_AFTER, true)
    ->addField('chatbellKey', 'chatbell_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('root', 'tl_page')
    ->applyToPalette('rootfallback', 'tl_page');
