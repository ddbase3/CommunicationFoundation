<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CommunicationFoundation for BASE3 Framework.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://base3.de
 * https://github.com/ddbase3/CommunicationFoundation
 **********************************************************************/

namespace Base3\CommunicationFoundation\Base;

use Base3\CommunicationFoundation\Api\ICommunicationAccountProvider;
use Base3\CommunicationFoundation\Api\ICommunicationAccount;
use RuntimeException;
use Base3\CommunicationFoundation\Dto\CommunicationAccountMetadata;

/** Shared base for public account sources. No fabricated fallback data. */
abstract class AbstractCommunicationAccountProvider implements ICommunicationAccountProvider {
	abstract public function getAccounts(): iterable;

	public function getAccount(string $id): ?ICommunicationAccount {
		$result = null;
		foreach ($this->getAccounts() as $account) {
			if (!$account instanceof ICommunicationAccount) throw new RuntimeException('Invalid account enumeration.');
			if ($account->getId() !== $id) continue;
			if ($result !== null) throw new RuntimeException('Duplicate account identifier.');
			$result = $account;
		}
		return $result;
	}
	public function getAccountMetadata(string $id): ?CommunicationAccountMetadata {
		return null;
	}
}
