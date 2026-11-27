<?php

declare(strict_types=1);

defined('TYPO3') or die();

// Register the static TypoScript template so it can be included from the
// Template module ("Include static (from extensions)"). Must live here, not in
// ext_localconf.php: addStaticFile() writes into $GLOBALS['TCA'], which is not
// loaded yet when ext_localconf.php runs (the template would be missing).
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'mignuti_chatbot',
    'Configuration/TypoScript',
    'Mignuti Chatbot'
);
