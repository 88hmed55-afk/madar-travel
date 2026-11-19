<?php

namespace App\Support;

use App\Models\IdempotencyKey;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class Idempotency
{
    /**
     * Execute a side-effecting operation at most once per scope+key.
     * Returns ['created' => bool, 'reference' => ?string, 'result' => mixed].
     */
    public static function run(string $scope, ?string $key, Closure $operation, ?string $referenceColumn = 'response_reference'): array
    {
        if (! $key) {
            $result = $operation();

            return ['created' => true, 'reference' => is_object($result) ? ($result->{$referenceColumn} ?? null) : null, 'result' => $result];
        }

        return DB::transaction(function () use ($scope, $key, $operation, $referenceColumn) {
            $existing = IdempotencyKey::where('scope', $scope)->where('idempotency_key', $key)->lockForUpdate()->first();

            if ($existing) {
                return [
                    'created' => false,
                    'reference' => $existing->response_reference,
                    'result' => $existing->result_snapshot,
                ];
            }

            try {
                $record = IdempotencyKey::create([
                    'scope' => $scope,
                    'idempotency_key' => $key,
                    'expires_at' => now()->addDays(7),
                ]);
            } catch (UniqueConstraintViolationException) {
                $record = IdempotencyKey::where('scope', $scope)->where('idempotency_key', $key)->firstOrFail();

                return [
                    'created' => false,
                    'reference' => $record->response_reference,
                    'result' => $record->result_snapshot,
                ];
            }

            $result = $operation();
            $reference = null;

            if (is_object($result)) {
                foreach ([$referenceColumn, 'public_reference', 'booking_no', 'quote_no', 'payment_no'] as $candidate) {
                    if (isset($result->{$candidate})) {
                        $reference = (string) $result->{$candidate};
                        break;
                    }
                }
            }

            $record->update([
                'response_reference' => $reference,
                'result_snapshot' => is_object($result) && method_exists($result, 'toArray') ? $result->toArray() : null,
            ]);

            return ['created' => true, 'reference' => $reference, 'result' => $result];
        });
    }

    public static function forget(string $scope, string $key): void
    {
        IdempotencyKey::where('scope', $scope)->where('idempotency_key', $key)->delete();
    }

    public static function assertKey(string $key): string
    {
        if (! preg_match('/^[A-Za-z0-9_\-]{8,120}$/', $key)) {
            throw new RuntimeException('Invalid idempotency key.');
        }

        return $key;
    }
}
