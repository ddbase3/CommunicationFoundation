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

namespace Base3\CommunicationFoundation\Model;

use Base3\CommunicationFoundation\Api\ICommunicationPost;
use Base3\CommunicationFoundation\Api\ICommunicationPublishRequest;
use Base3\CommunicationFoundation\Dto\PublishingTarget;

final class CommunicationPublishRequest implements ICommunicationPublishRequest {
	public function __construct(private readonly ICommunicationPost $post, private readonly PublishingTarget $target) {}
	/** {@inheritdoc} */
	public function getPost(): ICommunicationPost { return $this->post; }
	/** {@inheritdoc} */
	public function getTarget(): PublishingTarget { return $this->target; }
}
