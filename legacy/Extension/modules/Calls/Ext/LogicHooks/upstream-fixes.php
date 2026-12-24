<?php

// Correctifs de SuiteCRM (extension upstream-fixes): hooks of this module.

$hook_version = 1;

// Created through the API, missing from the calendar: see ApiParticipant.
/** @var array<string, list<array{int, string, string, string, string}>> $hook_array Set by SuiteCRM */
$hook_array['after_save'][] = [
    10,
    'upstream-fixes : la personne participe à ce qu\'elle crée par l\'API',
    'custom/include/upstream-fixes/ApiParticipant.php',
    'SuiteCrmExt\UpstreamFixes\ApiParticipant',
    'add',
];
