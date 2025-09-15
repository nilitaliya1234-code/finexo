<?php
return [
    'ctrl' => [
        'title' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'searchFields' => 'title,location',
        'iconfile' => 'EXT:myvendor_events/Resources/Public/Icons/tx_myvendorevents_domain_model_.gif',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        '1' => ['showitem' => 'title, date, location, image, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language, sys_language_uid, l10n_parent, l10n_diffsource, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden, starttime, endtime'],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'default' => 0,
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'foreign_table' => 'tx_myvendorevents_domain_model_',
                'foreign_table_where' => 'AND {#tx_myvendorevents_domain_model_}.{#pid}=###CURRENT_PID### AND {#tx_myvendorevents_domain_model_}.{#sys_language_uid} IN (-1,0)',
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        'label' => '',
                        'invertStateDisplay' => true
                    ]
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'datetime',
                'format' => 'datetime',
                'default' => 0,
                'behaviour' => [
                    'allowLanguageSynchronization' => true
                ]
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'datetime',
                'format' => 'datetime',
                'default' => 0,
                'range' => [
                    'upper' => mktime(0, 0, 0, 1, 1, 2038)
                ],
                'behaviour' => [
                    'allowLanguageSynchronization' => true
                ]
            ],
        ],

        'title' => [
            'exclude' => false,
            'label' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.title',
            'description' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.title.description',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'required' => true,
                'default' => ''
            ],
        ],
        'date' => [
            'exclude' => false,
            'label' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.date',
            'description' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.date.description',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'size' => 20,
                'required' => true,
                'default' => time()
            ],
        ],
        'location' => [
            'exclude' => false,
            'label' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.location',
            'description' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.location.description',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'image' => [
            'exclude' => false,
            'label' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.image',
            'description' => 'LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_domain_model_.image.description',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
            ],
        ],
    
    ],
];
