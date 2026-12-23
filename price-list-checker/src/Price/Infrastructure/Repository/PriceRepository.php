<?php

declare(strict_types=1);

namespace App\Price\Infrastructure\Repository;

use App\Price\Domain\Repository\PriceRepositoryInterface;
use App\Shared\Database\DbConnectionInterface;
use App\Shared\Transfer\PriceCheckerQueryParams;
use App\Shared\Transfer\PriceTransfer;

final class PriceRepository implements PriceRepositoryInterface
{
    private DbConnectionInterface $dbConnection;

    public function __construct(DbConnectionInterface $dbConnection)
    {
        $this->dbConnection = $dbConnection;
    }

    /**
     * @return list<PriceTransfer>
     */
    public function getPricesWithErrors(PriceCheckerQueryParams $checkerQueryParams): array
    {
        $query = <<<SQL
            SELECT bp.id_base_price as id,
                   bp.description,
                   ap.product_sku,
                   ap.price,
                   ap.currency
            FROM ACTUAL_PRICES ap
            LEFT JOIN BASE_PRICES bp ON (ap.id_actual_price = bp.id_base_price)
            WHERE ap.error_found = 1
            AND ap.updated_at > :min_last_update_date
SQL;
        /** @var list<array<string, null|scalar>> $queryResult */
        $queryResult = $this->dbConnection->query($query, [
            'min_last_update_date' => $checkerQueryParams->minLastUpdateDate(),
        ]);

        return $this->mapQueryResultToTransfer($queryResult);
    }

    /**
     * @param list<array<string, null|scalar>> $queryResult
     *
     * @return list<PriceTransfer>
     */
    private function mapQueryResultToTransfer(array $queryResult): array
    {
        return array_map(
            static fn (array $row) => (new PriceTransfer())
                ->setId((int) ($row['id'] ?? 0))
                ->setProductSku((string) ($row['product_sku'] ?? ''))
                ->setCurrency((string) ($row['currency'] ?? ''))
                ->setDescription((string) ($row['description'] ?? ''))
                ->setPrice((int) ($row['price'] ?? 0)),
            $queryResult
        );
    }
}
