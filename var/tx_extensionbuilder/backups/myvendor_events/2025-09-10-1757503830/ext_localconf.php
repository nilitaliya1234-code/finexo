<?php
defined('TYPO3') || die();

(static function() {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'MyvendorEvents',
        '',
        [
            
        ],
        [
            
        ],
        \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
    );

    // wizards
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
        'mod {
            wizards.newContentElement.wizardItems.ext-myvendor_events {
                header = Events Manager
                after = common
                elements {
                     {
                        iconIdentifier = tx_myvendorevents_
                        title = LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_.name
                        description = LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_.description
                        tt_content_defValues {
                            CType = myvendorevents_
                        }
                    }
                }
                show = *
            }
       }'
    );
})();
