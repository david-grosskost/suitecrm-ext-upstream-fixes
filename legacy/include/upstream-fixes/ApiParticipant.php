<?php

declare(strict_types=1);

namespace SuiteCrmExt\UpstreamFixes;

/**
 * SuiteCRM bug: a call or a meeting created through the V8 API is missing from
 * the calendar of the person who created it. The calendar shows those who take
 * part, not the owner (build_related_list_by_user_id). The form adds its author
 * (MeetingFormBase, CallFormBase: set_accept_status); the API does not, and
 * lets only administrators link a record to a user.
 *
 * This does what the form does, and no more: only for a new record, only
 * through the API, only for the person signed in, and only when the record is
 * assigned to them. Nobody else can be added this way.
 *
 * Remove this fix once the API of a SuiteCRM version adds the author.
 */
final class ApiParticipant
{
    /** after_save logic hook of Calls and Meetings. */
    public function add(\SugarBean $bean, string $event, mixed $arguments = null): void
    {
        $user = $GLOBALS['current_user'] ?? null;
        if (!is_object($user) || !method_exists($bean, 'set_accept_status')) {
            return;
        }

        $isNew = !isset($bean->fetched_row) || !is_array($bean->fetched_row) || $bean->fetched_row === [];
        if (self::applies($isNew, $_SERVER['REQUEST_URI'] ?? null, $bean->assigned_user_id ?? null, $user->id ?? null)) {
            $bean->set_accept_status($user, 'accept');
        }
    }

    /**
     * Whether the person signed in has just created, through the API, a record
     * of their own.
     */
    public static function applies(bool $isNew, mixed $address, mixed $assignedUserId, mixed $currentUserId): bool
    {
        return $isNew
            && is_string($address) && preg_match('#^[^?]*/Api/V8/#', $address) === 1
            && is_string($currentUserId) && $currentUserId !== ''
            && $assignedUserId === $currentUserId;
    }
}
