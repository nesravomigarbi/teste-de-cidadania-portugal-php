<?php
declare(strict_types=1);

namespace NesraVomigarbi\TesteDeCidadaniaPortugal;

use InvalidArgumentException;

/** Portuguese nationality statistics (INE acquisitions 2008-2025, Eurostat 1998-2024, Central Registry 1995-2024, IRN applications 2020-2025), CIPLE A2 exam data and the 2026 citizenship test rules as CSV. */
final class Dataset
{
    public const VERSION = '1.0.0';
    public const HOMEPAGE = 'https://teste-de-cidadania.com/';
    public const MAIN_TABLE = 'ine_aquisicao_nacionalidade_por_tipo_2008_2025';
    public const TABLES = ['caple_exames_niveis_precos_2026', 'caple_exames_portugues_lingua_estrangeira_2020', 'dgpj_registos_centrais_atos_nacionalidade_1995_2024', 'eurostat_aquisicao_cidadania_portugal_1998_2024', 'eurostat_aquisicao_cidadania_portugal_por_cidadania_anterior_2002_2024', 'fontes', 'ine_aquisicao_nacionalidade_por_tipo_2008_2025', 'ine_aquisicao_nacionalidade_sexo_residencia_2008_2025', 'irn_composicao_pedidos_e_pendentes_2020_2025', 'irn_pedidos_decisoes_nacionalidade_2020_2025', 'regras_nacionalidade_teste'];

    /** @var array<string, list<array<string, string>>> */
    private static array $cache = [];

    public static function rawCsv(string $name): string
    {
        $name = preg_replace('/\.csv$/', '', $name);
        if (!in_array($name, self::TABLES, true)) {
            throw new InvalidArgumentException("unknown table: $name");
        }
        return (string) file_get_contents(__DIR__ . '/../data/' . $name . '.csv');
    }

    /** @return list<array<string, string>> */
    public static function table(string $name): array
    {
        $name = preg_replace('/\.csv$/', '', $name);
        if (!isset(self::$cache[$name])) {
            $fh = fopen('php://memory', 'r+');
            fwrite($fh, self::rawCsv($name));
            rewind($fh);
            $head = fgetcsv($fh, 0, ',', '"', '');
            $rows = [];
            while (($r = fgetcsv($fh, 0, ',', '"', '')) !== false) {
                if ($r === [null]) { continue; }
                $rows[] = array_combine($head, array_pad($r, count($head), ''));
            }
            fclose($fh);
            self::$cache[$name] = $rows;
        }
        return self::$cache[$name];
    }

    /** @return int|null|list<array<string, string>> */
    public static function naturalisations(?int $ano = null, ?string $tipo = null)
    {
        $rows = array_values(array_filter(self::table(self::MAIN_TABLE), static function (array $r) use ($ano, $tipo): bool {
            return ($ano === null || $r['ano'] === (string) $ano) && ($tipo === null || $r['tipo'] === $tipo);
        }));
        if ($ano !== null && $tipo !== null) {
            return ($rows !== [] && $rows[0]['aquisicoes'] !== '') ? (int) $rows[0]['aquisicoes'] : null;
        }
        return $rows;
    }
}
