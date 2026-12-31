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

use Base3\CoreFoundation\Api\IBase;
use Base3\CommunicationFoundation\Dto\PublishingCapabilities;
use Base3\CommunicationFoundation\Dto\PublishingTarget;
use Base3\CommunicationFoundation\Exception\CommunicationPublishException;
use Base3\CommunicationFoundation\Exception\CommunicationValidationException;

/** Discoverable provider adapter. Authorization, account extraction, persistence and retries belong to the calling service. */
interface ICommunicationPublisher extends IBase {
	/** @return string Stable platform key. */
	public function getPlatform(): string;
	/** @return string Exact account tag used to select this implementation. */
	public function getAccountTag(): string;
	/** @return PublishingCapabilities Supported content and dynamic metadata definitions. No I/O. */
	public function getCapabilities(): PublishingCapabilities;
	/**
	 * Validate all content constraints before any mutation.
	 * @param ICommunicationPost $post Prepared content with server-controlled media sources.
	 * @throws CommunicationValidationException Unsupported or invalid content.
	 */
	public function validate(ICommunicationPost $post): void;
	/**
	 * Read-only remote verification of an account's configured target.
	 * @param IPublishingCredentials $credentials Server-side provider credentials.
	 * @return PublishingTarget Verified stable remote identity and display handle.
	 * @throws CommunicationPublishException Target cannot be verified.
	 */
	public function resolveTarget(IPublishingCredentials $credentials): PublishingTarget;
	/**
	 * Create one publication; a provider may require a preparatory upload. Never retry a mutation internally.
	 * @param ICommunicationPublishRequest $request Prepared content and verified target.
	 * @param IPublishingCredentials $credentials Current account credentials.
	 * @return ICommunicationPublishResult Confirmed, rejected or unknown; raw errors must not leak.
	 * @throws CommunicationValidationException Invalid content or target before mutation.
	 */
	public function publish(ICommunicationPublishRequest $request, IPublishingCredentials $credentials): ICommunicationPublishResult;
	/**
	 * Read the exact remote post using its recorded target and external ID.
	 * @param PublishingTarget $target Recorded stable target.
	 * @param string $externalId Recorded remote post identifier.
	 * @param IPublishingCredentials $credentials Current account credentials.
	 * @return ICommunicationPublishResult Sanitized observation, no remote mutation.
	 */
	public function getPost(PublishingTarget $target, string $externalId, IPublishingCredentials $credentials): ICommunicationPublishResult;
	/**
	 * Delete precisely the recorded remote post, at most one mutation per call.
	 * When supportsDeletion is false, reject without contacting the provider.
	 * @param PublishingTarget $target Recorded stable target.
	 * @param string $externalId Recorded remote post identifier.
	 * @param IPublishingCredentials $credentials Current account credentials.
	 * @return ICommunicationPublishResult Confirmed deletion, definitive rejection or unknown.
	 */
	public function deletePost(PublishingTarget $target, string $externalId, IPublishingCredentials $credentials): ICommunicationPublishResult;
}
