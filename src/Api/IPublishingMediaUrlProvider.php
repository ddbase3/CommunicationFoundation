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

use Base3\MediaFoundation\Builder\ImageEdit;

/**
 * Temporarily releases an already authorized, prepared media file for a
 * remote publisher that must fetch it by HTTPS.
 *
 * The source owner implements this contract. The publisher must not request
 * release during preview or accept client-supplied public URLs instead.
 */
interface IPublishingMediaUrlProvider {
	/**
	 * Invoke the consumer with a short-lived URL for exactly the prepared file
	 * or its explicitly requested derivative. The source must remain unchanged.
	 * Render before release; revoke and remove the derivative before returning.
	 * The URL permits repeated reads during processing, not browsing or writes.
	 * Revoke the URL before returning or propagating an exception. The URL must
	 * expire independently of successful cleanup. Never persist it in history.
	 *
	 * @param string $path Trusted local file path produced by the content owner.
	 * @param callable(string): mixed $consume Synchronous remote processing;
	 *        must not retain the URL or perform the final public mutation.
	 * @param ImageEdit|null $edit Optional renderer-independent transformation.
	 *        A failed or unsupported transformation must deny delivery.
	 * @return mixed The consumer result, after the release has been revoked.
	 * @throws \RuntimeException On invalid source, delivery or cleanup failure.
	 * @throws \Throwable The consumer's exception if processing fails.
	 */
	public function withPublicUrl(string $path, callable $consume, ?ImageEdit $edit = null): mixed;
}
