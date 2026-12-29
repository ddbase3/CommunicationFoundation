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

use Base3\CommunicationFoundation\Api\ICommunicationPost;
use Base3\CommunicationFoundation\Api\ICommunicationPublishedPost;
use DateTimeImmutable;
use InvalidArgumentException;

final class CommunicationPublishedPost implements ICommunicationPublishedPost {

	public function __construct(
		private readonly string $id,
		private readonly string $accountId,
		private readonly ICommunicationPost $post,
		private readonly DateTimeImmutable $publishedAt,
		private readonly ?DateTimeImmutable $updatedAt = null,
		private readonly bool $featured = false
	) {
		if (!preg_match('/^[a-z0-9_]{1,64}$/D', $id) || !preg_match('/^[a-z0-9_]{1,64}$/D', $accountId)
			|| ($updatedAt !== null && $updatedAt < $publishedAt)) throw new InvalidArgumentException('Invalid publication identity or time.');
	}

	public function getId(): string { return $this->id; }
	public function getAccountId(): string { return $this->accountId; }
	public function getPost(): ICommunicationPost { return $this->post; }
	public function getPublishedAt(): DateTimeImmutable { return $this->publishedAt; }
	public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }
	public function isFeatured(): bool { return $this->featured; }
}
