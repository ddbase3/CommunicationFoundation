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

use Base3\CommunicationFoundation\Dto\PublishingTarget;

/** Internal delivery request after account authorization, target resolution and media preparation. */
interface ICommunicationPublishRequest {
	/** @return ICommunicationPost Content with trusted server-internal media sources. */
	public function getPost(): ICommunicationPost;
	/** @return PublishingTarget Verified target, not caller-provided arbitrary credentials. */
	public function getTarget(): PublishingTarget;
}
