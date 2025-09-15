<?php
defined('TYPO3') or die();

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPlugin(
    [
        'Feature Box', // Label
        'feature_box', // CType
        'EXT:my_site/Resources/Public/Icons/feature-box.svg' // Optional icon
    ],
    'CType',
    'my_site'
);

$GLOBALS['TCA']['tt_content']['types']['feature_box'] = [
    'showitem' => '
        --palette--;;general,
        header, bodytext,
        image,
        --div--;Appearance,--palette--;;frames,
        --div--;Access,--palette--;;hidden
    ',
];


// Add custom field "sub_description"
$GLOBALS['TCA']['tt_content']['columns']['sub_description'] = [
    'exclude' => 0,
    'label' => 'Sub Description',
    'config' => [
        'type' => 'text',
        'cols' => 40,
        'rows' => 5,
    ],
];

$GLOBALS['TCA']['tt_content']['columns']['link'] = [
    'label' => 'Link',
    'config' => [
        'type' => 'input',
        'renderType' => 'inputLink',
        'eval' => 'trim',
        'softref' => 'typolink',
    ],
];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPlugin(
    [
        'About Block',
        'about_block',
        'EXT:my_site/Resources/Public/Icons/about-block.svg'
    ],
    'CType',
    'my_site'
);

$GLOBALS['TCA']['tt_content']['types']['about_block'] = [
    'showitem' => '
        --palette--;;general,
        header;Title,
        subheader;Subtitle,
        bodytext;Main Description,
        sub_description;Sub Description,
        image;Image,
        link;Read More Link,
        --div--;Appearance,
        --palette--;;frames,
        --div--;Access,
        --palette--;;hidden,
    ',
];


\TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\B13\Container\Tca\Registry::class)->configureContainer(
(
new \B13\Container\Tca\ContainerConfiguration(
'two-column-50', // CType
'2 Column Container (50%-50%))', // label
'', // description
[
    [
        ['name' => 'left side', 'colPos' => 200],
        ['name' => 'right side', 'colPos' => 201]
    ]
] // grid configuration
)
)
// set an optional icon configuration
->setIcon('EXT:site_config/Resources/Public/Icons/two-column-50.svg')
);


\TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\B13\Container\Tca\Registry::class)->configureContainer(
(
new \B13\Container\Tca\ContainerConfiguration(
'three-column', // CType
'3 Column Container)', // label
'', // description
[
    [
        ['name' => 'left side', 'colPos' => 100],
        ['name' => 'Center side', 'colPos' => 101],
        ['name' => 'right side', 'colPos' => 102]
    ]
] // grid configuration
)
)
// set an optional icon configuration
->setIcon('EXT:site_config/Resources/Public/Icons/three-column.svg')
);

