<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CommunicationFoundation for BASE3 Framework.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://base3.de
 * https://github.com/ddbase3/CommunicationFoundation
 **********************************************************************/

namespace Base3\CommunicationFoundation\Model;

use Base3\CommunicationFoundation\Api\ICommunicationAccount;
use Base3\CommunicationFoundation\Api\ICommunicationPostMedia;
use DateTimeImmutable;
use InvalidArgumentException;

final class CommunicationAccount implements ICommunicationAccount {

	public function __construct(
		private readonly string $id,
		private readonly string $name,
		private readonly string $summary,
		private readonly DateTimeImmutable $publishedAt,
		private readonly ?ICommunicationPostMedia $avatar = null,
		private readonly ?ICommunicationPostMedia $header = null
	) {
		if (!preg_match('/^[a-z0-9_]{1,64}$/D', $id) || ctype_digit($id) || trim($name) === '') throw new InvalidArgumentException('Invalid public account.');
	}

	public function getId(): string { return $this->id; }
	public function getName(): string { return $this->name; }
	public function getSummary(): string { return $this->summary; }
	public function getAvatar(): ?ICommunicationPostMedia { return $this->avatar; }
	public function getHeader(): ?ICommunicationPostMedia { return $this->header; }
	public function getPublishedAt(): DateTimeImmutable { return $this->publishedAt; }
}
