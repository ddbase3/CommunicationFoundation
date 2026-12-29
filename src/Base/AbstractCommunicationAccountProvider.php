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

/** Shared base for public account sources. No fabricated fallback data. */
abstract class AbstractCommunicationAccountProvider implements ICommunicationAccountProvider {
	abstract public function getAccounts(): iterable;
}
