# teste-de-cidadania-portugal

Data package from **[Teste de Cidadania (teste-de-cidadania.com)](https://teste-de-cidadania.com/)**, an independent site that explains the new Portuguese citizenship test (teste de nacionalidade), the CIPLE A2 exam and the route to Portuguese nationality, and has a free practice test. Portuguese nationality statistics (INE acquisitions 2008-2025, Eurostat 1998-2024, Central Registry 1995-2024, IRN applications 2020-2025), CIPLE A2 exam data and the 2026 citizenship test rules as CSV.

Interactive practice tool built on this dataset: [Teste de Cidadania](https://teste-de-cidadania.com/)

Data package for the dataset *Portuguese Citizenship Test and Naturalisation: INE Acquisitions of Portuguese Nationality 2008–2025, IRN Applications 2020–2025 and the 2026 Nationality Law Rules* (version 1.0.0).

- **Source repository:** https://github.com/nesravomigarbi/teste-de-cidadania-portugal-2026
- **License:** CC BY 4.0 (see `LICENSE`)
- **DOI:** [![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25002331.svg)](https://doi.org/10.5281/zenodo.25002331) [10.5281/zenodo.25002331](https://doi.org/10.5281/zenodo.25002331) (all versions: [10.5281/zenodo.25002330](https://doi.org/10.5281/zenodo.25002330))
- **Zenodo:** https://zenodo.org/records/25002331

It bundles INE figures on every acquisition of Portuguese nationality by foreigners since 2008 (by legal ground, sex and residence), Eurostat series 1998-2024 and by former citizenship, Central Registry nationality acts 1995-2024, IRN applications and backlog 2020 - June 2025, CAPLE language-exam data (CIPLE = A2) and the rules of the 2026 Nationality Law, each with its source.

## Install

```bash
composer require nesravomigarbi/teste-de-cidadania-portugal
```

## Usage

```php
use NesraVomigarbi\TesteDeCidadaniaPortugal\Dataset;

Dataset::naturalisations(2025, 'total');   // 25829
Dataset::table('regras_nacionalidade_teste'); // any CSV as an array of rows
```

`table(name)` returns any bundled CSV; every value is a string exactly as in the CSV files. `naturalisations()` reads `ine_aquisicao_nacionalidade_por_tipo_2008_2025`: without `ano` it returns rows, with `ano` and `tipo` it returns one number.

## Tables

- `caple_exames_niveis_precos_2026`
- `caple_exames_portugues_lingua_estrangeira_2020`
- `dgpj_registos_centrais_atos_nacionalidade_1995_2024`
- `eurostat_aquisicao_cidadania_portugal_1998_2024`
- `eurostat_aquisicao_cidadania_portugal_por_cidadania_anterior_2002_2024`
- `fontes`
- `ine_aquisicao_nacionalidade_por_tipo_2008_2025`
- `ine_aquisicao_nacionalidade_sexo_residencia_2008_2025`
- `irn_composicao_pedidos_e_pendentes_2020_2025`
- `irn_pedidos_decisoes_nacionalidade_2020_2025`
- `regras_nacionalidade_teste`

Column descriptions and sources are in the [dataset README](https://github.com/nesravomigarbi/teste-de-cidadania-portugal-2026#readme).

## Sources

INE indicator 0008368; Eurostat migr_acq; DGPJ open data (Conservatória dos Registos Centrais); IRN (July 2026); CAPLE (University of Lisbon); Lei Orgânica n.º 1/2026, Lei n.º 37/81, Portaria n.º 176/2014, Constitutional Court ruling 1133/2025 and the Council of Ministers communiqué of 29 October 2026. The package is independent and not affiliated with any Portuguese authority.

## Citation

> Vomigarbi, N. (2026). Portuguese Citizenship Test and Naturalisation: INE Acquisitions of Portuguese Nationality 2008–2025, IRN Applications 2020–2025 and the 2026 Nationality Law Rules (Version 1.0.0) [Data set]. Zenodo. https://doi.org/10.5281/zenodo.25002331

## Also available on

- [Hugging Face](https://huggingface.co/datasets/examen-civique-test/teste-de-cidadania-portugal-2026)
- [Kaggle](https://www.kaggle.com/datasets/nesravomigarbi/portugal-citizenship-and-naturalisation-2008-2026)
- [GitHub](https://github.com/nesravomigarbi/teste-de-cidadania-portugal-2026)
- [Zenodo (DOI 10.5281/zenodo.25002331)](https://doi.org/10.5281/zenodo.25002331)
- [DoltHub](https://www.dolthub.com/repositories/examen-civique-test/teste-cidadania-pt-2026)
- [PyPI](https://pypi.org/project/teste-de-cidadania-portugal/)
- [crates.io](https://crates.io/crates/teste-de-cidadania-portugal)
- [RubyGems](https://rubygems.org/gems/teste_de_cidadania_portugal)
- [Packagist](https://packagist.org/packages/nesravomigarbi/teste-de-cidadania-portugal)
- [Tableau Public](https://public.tableau.com/app/profile/nesra.vomigarbi/viz/PortugueseCitizenshipTestandNaturalisationINEAcquisitionsofPortugueseNationality20082025/AcquisitionsofPortuguesenationality20082025INE)
- [Datawrapper](https://datawrapper.dwcdn.net/b1hAL/1/)
- [Flourish](https://public.flourish.studio/visualisation/31192239/)

Interactive practice tool built on this dataset: [Teste de Cidadania](https://teste-de-cidadania.com/)

Ferramenta interativa de treino baseada nestes dados: [Teste de Cidadania](https://teste-de-cidadania.com/)
