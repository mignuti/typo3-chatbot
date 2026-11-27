<?php

/**
 * Extension Manager configuration for "mignuti_chatbot".
 */
$EM_CONF['mignuti_chatbot'] = [
    'title' => 'Mignuti Chatbot',
    'description' => 'AI chatbot for TYPO3, trained on your own content. Adds the chat widget to every page via a site set or static TypoScript template — no template editing.',
    'category' => 'plugin',
    'author' => 'Mignuti Media',
    'author_email' => 'media@mignuti.com',
    'author_company' => 'Mignuti Media',
    'state' => 'stable',
    'version' => '1.1.1',
    'constraints' => [
        'depends' => [
            'typo3' => '11.5.0-14.4.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
