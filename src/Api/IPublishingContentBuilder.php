<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CommunicationFoundation for BASE3 Framework.
 *
 * CommunicationFoundation extends the BASE3 framework with a shared API
 * foundation for platform-neutral publishing, outbound communication,
 * and reusable content delivery contracts across providers.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/communicationfoundation
 * https://github.com/ddbase3/CommunicationFoundation
 **********************************************************************/

namespace Base3\CommunicationFoundation\Api;

use Base3\CommunicationFoundation\Dto\PublishingEntry;
use Base3\CommunicationFoundation\Dto\PublishingDraft;
use Base3\CommunicationFoundation\Dto\PreparedPublishingContent;
use Base3\CoreFoundation\Api\IBase;

/** Discoverable source-type implementation. Runtime selects exactly one supporting builder. */
interface IPublishingContentBuilder extends IBase {
	/** @return bool Whether the entry type/tags are handled. No I/O. */
	public function supports(PublishingEntry $source): bool;

	/**
	 * @param PublishingEntry $source Authorized source.
	 * @param PublishingEntry $account Authorized target account descriptor without secrets.
	 * @param string $operation Current authorized operation.
	 * @return PublishingDraft Read-only editor proposal from available authorized source content.
	 * @throws \RuntimeException Source unavailable or excluded from publication.
	 */
	public function build(PublishingEntry $source, PublishingEntry $account, string $operation): PublishingDraft;

	/**
	 * Recheck the source-specific publication policy against current authorized resources.
	 * @param PublishingEntry $source Current authorized source.
	 * @param PublishingEntry $account Current authorized account descriptor.
	 * @param string $operation Current server-selected operation.
	 * @param PublishingDraft $draft Confirmed content, including selections derived from related entries.
	 * @return void
	 * @throws \RuntimeException If the source, required related data or a confirmed source-derived selection is unavailable, excluded or stale.
	 * No remote mutation or media staging.
	 */
	public function assertPublishable(PublishingEntry $source, PublishingEntry $account, string $operation, PublishingDraft $draft): void;

	/**
	 * Reauthorize the source and selected media, enforce source publication exclusions,
	 * materialize trusted media locally, and produce the existing CommunicationPost model.
	 * @param PublishingEntry $source Authorized source.
	 * @param PublishingEntry $account Authorized target account.
	 * @param PublishingDraft $draft Explicitly confirmed edited content.
	 * @param string $operation Current authorized operation.
	 * @return PreparedPublishingContent Caller must release in finally.
	 * @throws \RuntimeException Invalid/denied source or media; cleanup partial files before throwing.
	 */
	public function prepare(PublishingEntry $source, PublishingEntry $account, PublishingDraft $draft, string $operation): PreparedPublishingContent;
}
