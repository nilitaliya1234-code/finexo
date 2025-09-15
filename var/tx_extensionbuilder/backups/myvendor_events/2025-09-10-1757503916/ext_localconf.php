<?php
defined('TYPO3') || die();

(static function() {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'MyvendorEvents',
        'Eventlist',
        [
            \MyVendor\MyvendorEvents\Controller\EventController::class => 'list, show'
        ],
        [
            \MyVendor\MyvendorEvents\Controller\EventController::class => 'new, create, edit, update, delete'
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
                    eventlist {
                        iconIdentifier = tx_myvendorevents_eventlist
                        title = LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_eventlist.name
                        description = LLL:EXT:myvendor_events/Resources/Private/Language/locallang_db.xlf:tx_myvendorevents_eventlist.description
                        tt_content_defValues {
                            CType = myvendorevents_eventlist
                        }
                    }
                }
                show = *
            }
       }'
    );
})();
