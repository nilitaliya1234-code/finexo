<?php

defined('TYPO3') or die('Access denied.');

/***************
 * Add default RTE configuration
 */
$GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['my_site'] = 'EXT:my_site/Configuration/RTE/Default.yaml';

/***************
 * PageTS
 */
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('<INCLUDE_TYPOSCRIPT: source="FILE:EXT:my_site/Configuration/TsConfig/Page/All.tsconfig">');




$GLOBALS['TYPO3_CONF_VARS']['SYS']['form']['yamlConfigurations'][] = 'EXT:my_site/Configuration/Form/FormSetup.yaml';


