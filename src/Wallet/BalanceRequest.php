<?php

declare(strict_types=1);

namespace Beexar\Wallet;

final class BalanceRequest
{
    public function __construct(
        public readonly string $accountId,
        public readonly string $currency,
        public readonly string $gameId,
        public readonly ?string $sessionId = null,
        /** Echo of the launch request's session_payload; null when the launch sent none. */
        public readonly ?string $sessionPayload = null,
    ) {
    }
}
