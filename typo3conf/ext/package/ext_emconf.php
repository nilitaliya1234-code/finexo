<?php

/**
 * Extension Manager/Repository config file for ext "package".
 */
$EM_CONF[$_EXTKEY] = [
    'title' => 'package',
    'description' => '',
    'category' => 'templates',
    'constraints' => [
        'depends' => [
            'typo3' => '12.4.0-12.4.99',
            'fluid_styled_content' => '12.4.0-12.4.99',
            'rte_ckeditor' => '12.4.0-12.4.99',
        ],
        'conflicts' => [
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'Company\\Package\\' => 'Classes',
        ],
    ],
    'state' => 'stable',
    'uploadfolder' => 0,
    'createDirs' => '',
    'clearCacheOnLoad' => 1,
    'author' => 'nil',
    'author_email' => 'nilitaliya1801@gmail.com',
    'author_company' => 'company',
    'version' => '1.0.0',
];
