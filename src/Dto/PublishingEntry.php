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

use Base3\CommunicationFoundation\Exception\CommunicationValidationException;

/** Non-secret, actor-authorized identity of a publishing source or account entry. */
final class PublishingEntry {

	/** @param list<string> $tags Current entry system tags. */
	public function __construct(
		public readonly int $id,
		public readonly string $uuid,
		public readonly string $revision,
		public readonly string $type,
		public readonly string $name,
		public readonly array $tags,
		public readonly bool $archived
	) {
		if ($id <= 0 || $uuid === '' || strlen($uuid) > 80 || $type === '') {
			throw new CommunicationValidationException('publishing_invalid_entry');
		}
		foreach ($tags as $tag) {
			if (!is_string($tag)) throw new CommunicationValidationException('publishing_invalid_entry');
		}
	}

	/** @return array Non-secret descriptor suitable for transport. */
	public function toArray(): array {
		return ['id' => $this->id, 'uuid' => $this->uuid, 'revision' => $this->revision,
			'type' => $this->type, 'name' => $this->name, 'tags' => $this->tags, 'archived' => $this->archived];
	}
}
