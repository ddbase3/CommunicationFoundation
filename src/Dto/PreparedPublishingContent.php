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

namespace Base3\CommunicationFoundation\Dto;

use Base3\CommunicationFoundation\Api\ICommunicationPost;
use Closure;

/** Prepared content for one operation. Temporary media lifetime is owned by the source builder. */
final class PreparedPublishingContent {
	private ?Closure $release;

	/**
	 * @param ICommunicationPost $post Prepared content with trusted local media sources.
	 * @param list<array{entry_id:int,sha256:string}> $mediaDigests Audit evidence for the actual transmitted bytes.
	 * @param Closure $release Idempotent cleanup supplied by the owning source builder.
	 */
	public function __construct(
		public readonly ICommunicationPost $post,
		public readonly array $mediaDigests,
		Closure $release
	) { $this->release = $release; }

	/** Clean up temporary media; never call the remote provider. */
	public function release(): void {
		$release = $this->release;
		$this->release = null;
		if ($release !== null) $release();
	}
}
