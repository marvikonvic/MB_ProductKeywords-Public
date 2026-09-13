# Magento 2 Product Keywords Generator 1.0.2

[Srpski](#srpski) | [English](#english)

---

# Srpski

## Pregled

Magento 2 modul automatski generiše sadržaj postojećeg globalnog product atributa `keywords` radi poboljšanja interne kataloške pretrage preko OpenSearch-a.

Modul koristi naziv proizvoda, dozvoljene vrednosti filterable atributa, Category pravila, Attribute Set pravila i ručno definisane sinonime. Podržava Preview, readiness proveru, kontrolisanu masovnu obradu, dashboard, operativni log i audit log.

Podešavanja modula: **Stores → Configuration → Extensions → Product Keywords Generator**.

## Funkcije

- Generisanje ključnih reči iz naziva proizvoda, atributa `model` i dozvoljenih vrednosti filterabilnih atributa.
- Dodavanje modela bez razmaka i uklanjanje duplih ključnih reči.
- Pravila za kategorije i atribut setove, sa prilagođenim izrazima, prioritetima i podrškom za `{category}`.
- Pretraga i višestruki izbor kategorija, podkategorija i atribut setova u pravilima.
- Isključivanje pojedinačnih atributa i celih atribut setova iz obrade.
- Preview, režimi generisanja i Force Regenerate, uz poštovanje ručne zaštite i isključenih atribut setova.
- Provere spremnosti proizvoda: opis, slika, status, vidljivost i potrebne vrednosti atributa.
- Asinhroni poslovi, obrada u batch-evima, CLI i automatsko dodavanje u red nakon čuvanja proizvoda.
- Dashboard, statusi proizvoda, pregled poslova, operativni log i audit log.
- Podešavanje indeksiranja kataloške pretrage, detaljnosti logovanja i zadržavanja logova.
- Navigaciona dugmad u Stores → Configuration → Extensions → Product Keywords Generator, uz ACL kontrolu pristupa.
- Engleski Admin tekstovi i srpski latinični prevodi.

## Isključeni atribut setovi

U podešavanjima modula, odmah posle **Excluded Attribute Codes**, polje **Excluded Attribute Sets** omogućava izbor više atribut setova. Proizvodi iz tih setova preskaču se pri generisanju, uključujući **Force Regenerate** i **Preview**. Postojeće ključne reči i stanje ručne zaštite ostaju sačuvani. Prazan izbor ne isključuje nijedan set. Izuzetak se proverava i za već kreirane poslove kada obrada stigne do proizvoda.

## Postojeći ciljni atribut

Attribute code: `keywords`

## Izvori ključnih reči

Konačan redosled je:

```text
Pun naziv proizvoda
→ vrednost atributa model
→ model bez razmaka
→ pojedinačni pojmovi iz naziva
→ normalizovane varijante
→ dozvoljene vrednosti Filterable (with results) atributa
→ Attribute Set custom vrednosti
→ Category custom vrednosti
→ ručno definisani sinonimi
```

Generator mora:

- ukloniti duplikate bez obzira na velika i mala slova;
- ukloniti prazne elemente i višestruke zareze;
- sačuvati korisne oznake kao što su `32"`, `100Hz`, `4ms` i šifre modela;
- dodati korisne varijante kao što su `32`, `100 Hz`, `4 ms` ili spojeni model;
- poštovati maksimalnu dužinu atributa;
- koristiti stabilan redosled prema prioritetu pravila;
- ne menjati Magento core kod.

## Primeri

Naziv:

```text
Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV
```

Osnovni rezultat:

```text
Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV, Hisense, TELEVIZOR, 50A6Q, 50", 50, LED, 4K, 4 K, SMART, TV
```

Naziv:

```text
BEKO APARAT ZA KAFU CEP 5464 DX
```

Filterable vrednosti:

```text
Vrsta: Aparati za espresso kafu
Sistem: Potpuno automatski
Tip aparata: Ugradni
```

Rezultat:

```text
BEKO APARAT ZA KAFU CEP 5464 DX, BEKO, APARAT ZA KAFU, CEP 5464 DX, CEP5464DX, Aparati za espresso kafu, Potpuno automatski, Ugradni
```

Dodaje se samo vrednost atributa. Labele `Vrsta`, `Sistem` i `Tip aparata` ne dodaju se u `keywords`.

## Product atributi

Modul koristi isključivo vrednosti atributa koji imaju:

```text
Use in Layered Navigation = Filterable (with results)
is_filterable = 1
```

Ne koriste se:

- `Filterable (no results)` odnosno `is_filterable = 2`;
- atributi sa `is_filterable = 0`;
- Description i Short Description kao izvori ključnih reči;
- Text Field atributi koji ne ispunjavaju dozvoljeni filterable uslov;
- atributi koji se nalaze na listi izuzetaka.

Za Multiselect atribut svaka izabrana opcija dodaje se kao posebna vrednost. Prazne vrednosti se preskaču.

## Lista izuzetaka

Admin konfiguracija sadrži podesivu listu `Excluded Attribute Codes`.

Podrazumevane vrednosti su:

```text
boja_all
energetski_razred_all
```

Njihove vrednosti ne dodaju se čak ni kada su atributi `Filterable (with results)`.

Primer:

```text
Vrsta: Frižideri sa zamrzivačem
Tip aparata: Ugradni
Boja: Bela                   [boja_all]
Energetski razred: E         [energetski_razred_all]
```

Dodaje se:

```text
Frižideri sa zamrzivačem, Ugradni
```

Administrator može dodavati i uklanjati attribute kodove. Prazni i nepostojeći kodovi ignorišu se uz upozorenje. Preview i log prikazuju šta je isključeno i zašto.

## Category i Attribute Set pravila

Pravila se održavaju na posebnoj Admin stranici. Svako pravilo sadrži:

- naziv;
- Active/Inactive status;
- tip: Category ili Attribute Set;
- jednu ili više kategorija ili Attribute Setova;
- custom keywords vrednost;
- prioritet;
- način primene, podrazumevano Append;
- `Apply to Child Categories` za Category pravila.

Ako proizvod odgovara većem broju aktivnih pravila, primenjuju se sva prema prioritetu, a duplikati se uklanjaju.

Attribute Set pravila daju opšte termine za tip proizvoda. Category pravila dodaju preciznije komercijalne termine.

## Predlozi bez veštačke inteligencije

Modul može administratoru da predloži:

- filterable atribute koji još nisu iskorišćeni;
- najčešće vrednosti po Attribute Setu;
- spojene i razdvojene varijante modela;
- vrednosti koje su već prisutne u nazivu;
- sinonime koje administrator može ručno definisati i odobriti.

Predlog ne menja proizvod dok ga administrator ne odobri, osim determinističkih vrednosti koje su već dozvoljene konfiguracijom.

## Readiness provera i statusi

Podržani statusi proizvoda:

- `Waiting for Product Data` — proizvod nema sve zahtevane podatke;
- `Waiting for Product Attributes` — očekivane attribute vrednosti nisu popunjene;
- `Pending` — proizvod je spreman i čeka obradu;
- `Generated` — modul je uspešno generisao `keywords`;
- `Skipped` — proizvod je preskočen prema pravilima;
- `Manually Protected` — automatske izmene su zabranjene;
- `Error` — obrada nije uspela.

Prelaz spremnog proizvoda:

```text
Waiting for Product Data / Waiting for Product Attributes
→ Pending
→ Generated
```

Readiness uslovi su podesivi:

- Require Description;
- Require Base Image;
- Require Filterable Attribute Value;
- obavezni attribute kodovi prema Attribute Setu;
- proveravaj samo Enabled proizvode;
- proveravaj samo proizvode vidljive u Catalog/Search.

Ako nedostaju opis, glavna slika ili obavezne attribute vrednosti, proizvod ostaje na odgovarajućem Waiting statusu. Dashboard prikazuje tačan razlog i podatke koji nedostaju.

## Proizvodi bez odgovarajućih atributa

Treba razlikovati dva slučaja.

### Attribute Set ima dozvoljene atribute, ali proizvod nema vrednosti

Proizvod dobija:

```text
Waiting for Product Attributes
```

### Attribute Set nema nijedan dozvoljeni filterable atribut

Proizvod ne ostaje zauvek na čekanju. Generator koristi naziv, normalizovane varijante, Attribute Set pravila, Category pravila i ručne sinonime:

```text
Pending → Generated
```

Log beleži:

```text
Generated without product attribute values — no eligible filterable attributes exist in the Attribute Set.
```

Proizvodi koji imaju samo Text Field atribute tretiraju se na isti način: njihove vrednosti se ne koriste, a obrada nastavlja sa drugim raspoloživim izvorima.

## Readiness režim prema Attribute Setu

Svaki Attribute Set može imati jedan od režima:

1. `Require Filterable Attributes` — sve konfigurisane obavezne vrednosti moraju biti popunjene.
2. `Use Filterable Attributes When Available` — koristi dozvoljene vrednosti ako postoje, ali njihov nedostatak ne blokira obradu. Ovo je podrazumevano.
3. `No Product Attributes Required` — obrada ne zahteva product attribute vrednosti.

Za setove kao što su frižideri, televizori i aparati za kafu administrator može uključiti stroži režim i izabrati obavezne attribute kodove.

## Preskakanje i režimi generisanja

Modul u sopstvenoj evidenciji čuva da li je proizvod ranije obrađen. Ne oslanja se samo na to da li je `keywords` popunjen.

Režimi:

1. `Generate Only Once` — ranije uspešno obrađen proizvod dobija `Skipped`. Ovo je podrazumevano.
2. `Generate Only When Keywords Is Empty` — preskače svaki proizvod koji već ima vrednost.
3. `Regenerate When Source Data Changes` — ponavlja obradu kada se promene relevantni izvori.
4. `Always Regenerate` — koristi se samo za eksplicitni `Force Regenerate`.

Razlozi za `Skipped`:

- already generated by module;
- keywords field is not empty;
- manually protected;
- generated value is unchanged.

Promene pravila, liste izuzetaka ili atributa utiču na nove obrade i `Force Regenerate`. Već obrađeni proizvodi ostaju `Skipped` u režimu `Generate Only Once`.

## Evidencija proizvoda

Za svaki proizvod modul čuva najmanje:

- product ID i store ID radi sledljivosti;
- status;
- datum poslednje obrade;
- hash relevantnih ulaznih podataka;
- hash rezultata;
- ID poslednjeg joba;
- razlog čekanja ili preskakanja;
- poslednju grešku.

Podaci se čuvaju u tabelama modula kreiranim kroz Magento declarative schema.

## Dashboard

Dashboard prikazuje:

- ukupan broj proizvoda;
- Waiting for Product Data;
- Waiting for Product Attributes;
- Pending;
- Generated with Attribute Values;
- Generated without Eligible Attributes;
- Skipped;
- Manually Protected;
- Errors;
- broj aktivnih Category i Attribute Set pravila;
- datum, trajanje i status poslednjeg joba;
- poslednja upozorenja i greške.

Klik na Waiting status otvara proizvode sa kolonama:

```text
SKU | Product | Missing Description | Missing Image | Missing Attributes | Updated At
```

Dashboard akcije:

- Generate Missing Keywords;
- Regenerate Selected Products;
- Regenerate All;
- Force Regenerate;
- Preview;
- Refresh Statistics;
- Reindex Catalog Search.

## Preview

Preview ne menja proizvod i koristi istu servisnu logiku kao stvarno generisanje. Prikazuje:

```text
Product Name
Generated from Name
Included Filterable Attribute Values
Excluded Attribute Values and Reasons
Attribute Set Additions
Category Additions
Manual Synonyms
Missing Required Data
Matched Rules
Final Keywords
Warnings
```

## Jobovi i masovna obrada

Masovna obrada ne radi u jednom Admin HTTP zahtevu. Kreira se job, a proizvodi se obrađuju u kontrolisanim batch-evima preko Magento crona ili message queue sistema.

Job sadrži:

- izvor: Admin, CLI, cron ili automatska obrada;
- tip operacije i administratora koji ju je pokrenuo;
- vreme početka i završetka;
- Pending, Running, Completed, Completed with Errors ili Failed status;
- broj pronađenih, obrađenih, izmenjenih, nepromenjenih, preskočenih, waiting i neuspešnih proizvoda.

CLI podržava početnu obradu, obradu nedostajućih vrednosti i eksplicitnu kompletnu regeneraciju.

## Operativni i audit log

Operativni log beleži šta je generator uradio proizvodima. Audit log beleži ko je napravio, promenio, uključio, isključio ili obrisao pravilo, promenio konfiguraciju ili pokrenuo operaciju.

Detaljni zapis može sadržati:

- SKU i product ID;
- prethodnu i novu vrednost;
- uključene i isključene attribute vrednosti;
- primenjena pravila;
- rezultat i razlog čekanja ili preskakanja;
- grešku i vreme obrade.

Podešavanja loga:

- detaljno logovanje;
- čuvanje 30, 60 ili 90 dana;
- automatsko čišćenje;
- maksimalan broj detaljnih zapisa;
- logovanje nepromenjenih proizvoda;
- CSV izvoz;
- ručno brisanje uz ACL i potvrdu.

## OpenSearch indeksiranje

Nakon promene `keywords` vrednosti koristi se standardni Magento mehanizam za `catalogsearch_fulltext` indeks.

Masovni job ne pokreće puni reindex posle svakog proizvoda. Reindex se izvršava jednom nakon batch obrade ili se promene prepuštaju indexeru u schedule režimu.

`Search Weight = 2` nije najviša Magento težina. Pre produkcije treba uporediti težine `name`, `sku`, `description` i `short_description` atributa i testirati relevantnost na realnim upitima.

## Jezici i scope

Svi source stringovi modula su na engleskom. Srpski latinica se obezbeđuje kroz:

```text
i18n/sr_Latn_RS.csv
```

Srpski tekst se ne hardkoduje u PHP, XML, JavaScript ili PHTML datotekama.

Pošto je `keywords` globalan, proizvod nema različitu vrednost po Store View-u. Zajednička vrednost može sadržati srpske i engleske termine.

Podrazumevani izvor naziva je `Default Values` scope. Buduća opcija može uključiti nazive iz izabranih Store View-ova u zajedničku globalnu vrednost.

## ACL i pristup

```text
Keywords Generator
├── Dashboard
├── Rules
│   ├── View
│   ├── Save
│   └── Delete
├── Generate Keywords
├── Force Regenerate
├── Logs
│   ├── View
│   ├── Export
│   └── Delete
├── Reindex Search
└── Configuration
```

Inicijalni pristup ima samo Admin uloga sa `All / Full Access`. Druge uloge ne dobijaju pristup automatski, ali im se resursi mogu eksplicitno dodeliti kroz Magento Role Resources.

Sve Admin operacije koje menjaju podatke koriste POST, Magento form key, ACL proveru i potvrdu za rizične masovne akcije.

## Admin stranice

- Dashboard;
- Rules;
- Jobs;
- Logs;
- Configuration.

## Tehnički principi

- Magento dependency injection bez direktnog ObjectManager-a;
- service contracts za poslovnu logiku;
- repositories i ResourceModel sloj za podatke;
- `db_schema.xml` za tabele;
- odvojeni generator, normalizer, attribute eligibility, readiness, rule matcher, job processor i logger servisi;
- ista logika za Preview, automatsku i masovnu obradu;
- idempotentna obrada i zaštita od paralelnog procesiranja;
- transakcije i zaključavanje gde su potrebni;
- PHP strict types i Magento coding standards;
- bez izmene Magento core datoteka.

## Kriterijumi prihvatanja

- Generiše očekivani `keywords` iz naziva i dozvoljenih izvora.
- Koristi samo `Filterable (with results)` attribute vrednosti.
- Ne koristi `boja_all` i `energetski_razred_all` niti druge kodove sa liste izuzetaka.
- Dodaje samo attribute vrednost, bez labele atributa.
- Proizvodi sa nedostajućim obaveznim podacima dobijaju tačan Waiting status.
- Proizvodi bez dozvoljenih atributa ne ostaju beskonačno na čekanju.
- Category i Attribute Set pravila rade prema prioritetu.
- Duplikati i prazni elementi se ne upisuju.
- Generate Only Once preskače već obrađene proizvode.
- Preview ništa ne upisuje.
- Dashboard, jobovi i logovi daju tačan trag obrade.
- Pristup je inicijalno ograničen na Full Access Admin.
- Admin radi na engleskom i srpskom latinicom.
- OpenSearch dobija promene kroz Magento indeksiranje.
- Ručne vrednosti se ne prepisuju bez eksplicitnog režima ili Force Regenerate akcije.

## Informacije potrebne pre instalacije i runtime potvrde

- Magento 2 i PHP verzija;
- Magento Open Source ili Adobe Commerce;
- vendor i naziv modula;
- `backend_type` i maksimalna dužina atributa `keywords`;
- veličina kataloga;
- Update on Save ili Update by Schedule režim;
- dostupnost RabbitMQ-a;
- batch veličina i politika čuvanja logova;
- konačni readiness zahtevi po Attribute Setu.

## Instalacija i komande

Composer paket je `mb/module-product-keywords`, a Magento modul `MB_ProductKeywords`. Kopirajte paket kroz Composer repository ili u `app/code/MB/ProductKeywords`, zatim iz Magento root direktorijuma pokrenite:

```bash
bin/magento module:enable MB_ProductKeywords
bin/magento setup:upgrade
bin/magento cache:clean
```

Generisanje kroz CLI:

```bash
# Kreira asinhroni job
bin/magento mb:product-keywords:generate

# Odmah obrađuje batch-eve
bin/magento mb:product-keywords:generate --sync

# Prisilno regeneriše izabrani proizvod
bin/magento mb:product-keywords:generate --force --product-id=123 --sync
```

Cron mora redovno da izvršava Magento cron. Ako je `Automatically Reindex Catalog Search = No`, završeni job invalidira `catalogsearch_fulltext`; reindex izvršava schedule indexer ili administrator.

## Snimci ekrana

Prikaz modula na Stagento instalaciji. Snimci prikazuju konkretna podešavanja i podatke sa te instalacije.

### Navigacija

![Navigacija](docs/screenshots/navigation.png)

### Opšta podešavanja

![Opšta podešavanja](docs/screenshots/general.png)

### Provera spremnosti

![Provera spremnosti](docs/screenshots/readiness.png)

### Obrada i logovanje

![Obrada i logovanje](docs/screenshots/processing-logging.png)

### Pravilo za atribut set

![Pravilo za atribut set](docs/screenshots/rules.png)

### Poslovi generisanja

![Poslovi generisanja](docs/screenshots/keyword-jobs.png)

### Statusi proizvoda — pregled

![Statusi proizvoda — pregled](docs/screenshots/product-statuses-1.png)

### Statusi proizvoda — čekanje na podatke

![Statusi proizvoda — čekanje na podatke](docs/screenshots/product-statuses-2.png)

### Statusi proizvoda — razlozi preskakanja

![Statusi proizvoda — razlozi preskakanja](docs/screenshots/product-statuses-3.png)

### Log generisanja

![Log generisanja](docs/screenshots/product-logs.png)

### Ključne reči na proizvodu

![Ključne reči na proizvodu](docs/screenshots/keywords-1.png)

### Ključne reči — nastavak prikaza

![Ključne reči — nastavak prikaza](docs/screenshots/keywords-2.png)

## Izmene u verziji 1.0.2

- Podešavanja su premeštena u **Stores → Configuration → Extensions → Product Keywords Generator**.
- Dodato je polje **Excluded Attribute Sets** odmah posle **Excluded Attribute Codes**, sa izborom više atribut setova.
- Proizvodi iz izabranih setova preskaču se u redovnoj obradi, **Force Regenerate** i **Preview**. Postojeće ključne reči i ručna zaštita ostaju sačuvani.
- Prazan izbor ne isključuje nijedan atribut set. Preskakanje tokom generisanja beleži se u logu.
- Ažurirani su srpski prevodi i dokumentacija.

## Izmene u verziji 1.0.1

- Novi redosled ključnih reči: pun naziv proizvoda → vrednost atributa `model` → model bez razmaka → ostali pojmovi i vrednosti kao ranije.
- Atribut `model` se uključuje i kada nije filterabilan. Prazna vrednost se preskače, a duplikati se uklanjaju.
- Primer: `BEKO UGRADNI KOMBINOVANI FRIŽIDER BCNE 400 E40SN, BCNE 400 E40SN, BCNE400E40SN, BEKO, UGRADNI, KOMBINOVANI, FRIŽIDER, BCNE, 400, E40SN`.
- Rules formular prikazuje odgovarajući izbor prema polju **Rule Type**: **Category** prikazuje sve kategorije i podkategorije iz svih stabala, a **Attribute Set** sve atribut setove proizvoda.
- Oba izbora podržavaju pretragu i izbor više stavki. Stablo kategorija podržava sve nivoe podkategorija.
- **Apply to Child Categories** prikazuje se samo za kategorijska pravila.
- Postojeća pravila za kategorije i atribut setove, `{category}` i normalizacija dijakritike ostaju nepromenjeni.

Za već obrađene proizvode u režimu **Generate Only Once**, novi redosled se primenjuje nakon **Force Regenerate**. Postojeće provere spremnosti i ručna zaštita proizvoda i dalje važe.

---

# English

## Overview

This Magento 2 module automatically generates content for the existing global `keywords` product attribute to improve internal catalog search through OpenSearch.

It uses the product name, eligible filterable attribute values, Category rules, Attribute Set rules, and manually defined synonyms. It provides Preview, readiness checks, controlled bulk processing, a dashboard, operational logs, and audit logs.

Module settings: **Stores → Configuration → Extensions → Product Keywords Generator**.

## Features

- Generate keywords from the product name, `model` attribute and eligible filterable attribute values.
- Add the model without spaces and remove duplicate keywords.
- Category and attribute set rules with custom terms, priorities and `{category}` support.
- Search and multiple selection of categories, subcategories and attribute sets in rules.
- Exclude individual attributes and entire attribute sets from processing.
- Preview, generation modes and Force Regenerate, respecting manual protection and excluded attribute sets.
- Product readiness checks for description, image, status, visibility and required attribute values.
- Asynchronous jobs, batch processing, CLI and automatic queuing after product save.
- Dashboard, product statuses, job monitoring, operational logs and audit logs.
- Configurable catalog search indexing, logging detail and log retention.
- Navigation buttons under Stores → Configuration → Extensions → Product Keywords Generator with ACL access control.
- English Admin text and Serbian Latin translations.

## Excluded attribute sets

In module configuration, **Excluded Attribute Sets** follows **Excluded Attribute Codes** and supports selecting multiple product attribute sets. Products in these sets are skipped during generation, including **Force Regenerate** and **Preview**. Existing keywords and manual protection state are preserved. An empty selection excludes no sets. The exclusion also applies to queued jobs when each product is processed.

## Existing target attribute

Attribute code: `keywords`

## Keyword sources

The final order is:

```text
Full product name
→ model attribute value
→ model without spaces
→ individual name terms
→ normalized variants
→ eligible Filterable (with results) attribute values
→ Attribute Set custom values
→ Category custom values
→ manually defined synonyms
```

The generator must:

- remove duplicates case-insensitively;
- remove empty elements and repeated commas;
- preserve useful terms such as `32"`, `100Hz`, `4ms`, and model codes;
- add useful variants such as `32`, `100 Hz`, `4 ms`, or a joined model code;
- respect the attribute length limit;
- maintain deterministic ordering based on rule priority;
- never modify Magento core code.

## Examples

Product name:

```text
Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV
```

Base result:

```text
Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV, Hisense, TELEVIZOR, 50A6Q, 50", 50, LED, 4K, 4 K, SMART, TV
```

Product name:

```text
BEKO APARAT ZA KAFU CEP 5464 DX
```

Filterable values:

```text
Type: Espresso coffee machines
System: Fully automatic
Appliance type: Built-in
```

Result:

```text
BEKO APARAT ZA KAFU CEP 5464 DX, BEKO, APARAT ZA KAFU, CEP 5464 DX, CEP5464DX, Espresso coffee machines, Fully automatic, Built-in
```

Only the attribute value is added. Labels such as `Type`, `System`, and `Appliance type` are not added to `keywords`.

## Product attributes

The module uses only values from attributes configured as:

```text
Use in Layered Navigation = Filterable (with results)
is_filterable = 1
```

It does not use:

- `Filterable (no results)`, which is `is_filterable = 2`;
- attributes with `is_filterable = 0`;
- Description or Short Description as keyword sources;
- Text Field attributes that do not meet the eligible filterable condition;
- attributes included in the exclusion list.

For Multiselect attributes, every selected option is added as a separate value. Empty values are skipped.

## Attribute exclusion list

Admin configuration provides an editable `Excluded Attribute Codes` list.

Default values:

```text
boja_all
energetski_razred_all
```

Their values are never added, even if the attributes are `Filterable (with results)`.

Example:

```text
Type: Refrigerators with freezer
Appliance type: Built-in
Color: White                  [boja_all]
Energy class: E               [energetski_razred_all]
```

Added values:

```text
Refrigerators with freezer, Built-in
```

Administrators can add or remove attribute codes. Empty or unknown codes are ignored with a warning. Preview and logs show which values were excluded and why.

## Category and Attribute Set rules

Rules are managed on a dedicated Admin page. Each rule contains:

- name;
- Active/Inactive status;
- Category or Attribute Set type;
- one or more categories or Attribute Sets;
- custom keyword values;
- priority;
- application mode, with Append as the default;
- `Apply to Child Categories` for Category rules.

When multiple active rules match, all are applied by priority and duplicate values are removed.

Attribute Set rules provide broad product-type terms. Category rules provide more specific commercial terms.

## Suggestions without artificial intelligence

The module can suggest:

- filterable attributes not yet used;
- common values per Attribute Set;
- joined and separated model variants;
- values already present in the product name;
- synonyms that an administrator can define and approve manually.

A suggestion does not modify a product until approved, except for deterministic values already permitted by configuration.

## Readiness checks and statuses

Supported product statuses:

- `Waiting for Product Data` — required product data is missing;
- `Waiting for Product Attributes` — expected attribute values are missing;
- `Pending` — the product is ready and waiting for processing;
- `Generated` — the module generated `keywords` successfully;
- `Skipped` — the product was skipped according to configuration;
- `Manually Protected` — automatic changes are prohibited;
- `Error` — processing failed.

Ready-product transition:

```text
Waiting for Product Data / Waiting for Product Attributes
→ Pending
→ Generated
```

Readiness requirements are configurable:

- Require Description;
- Require Base Image;
- Require Filterable Attribute Value;
- required attribute codes per Attribute Set;
- check Enabled products only;
- check products visible in Catalog/Search only.

If the description, base image, or required attribute values are missing, the product remains in the corresponding Waiting status. The dashboard shows the exact reason and missing data.

## Products without eligible attributes

Two cases must be handled separately.

### The Attribute Set has eligible attributes, but the product has no values

The product receives:

```text
Waiting for Product Attributes
```

### The Attribute Set has no eligible filterable attributes

The product must not wait forever. The generator uses its name, normalized variants, Attribute Set rules, Category rules, and manual synonyms:

```text
Pending → Generated
```

The log records:

```text
Generated without product attribute values — no eligible filterable attributes exist in the Attribute Set.
```

Products that only have Text Field attributes follow the same behavior: those values are not used, and processing continues with other available sources.

## Readiness mode per Attribute Set

Each Attribute Set supports one mode:

1. `Require Filterable Attributes` — all configured required values must be populated.
2. `Use Filterable Attributes When Available` — eligible values are used when present, but missing values do not block processing. This is the default.
3. `No Product Attributes Required` — processing does not require product attribute values.

For sets such as refrigerators, televisions, and coffee machines, an administrator can enable strict mode and select required attribute codes.

## Skipping and generation modes

The module keeps its own record of whether it previously processed a product. It does not rely only on whether `keywords` has a value.

Modes:

1. `Generate Only Once` — a previously generated product is `Skipped`. This is the default.
2. `Generate Only When Keywords Is Empty` — any product with an existing value is skipped.
3. `Regenerate When Source Data Changes` — processing repeats when relevant sources change.
4. `Always Regenerate` — used only for an explicit `Force Regenerate` action.

Skip reasons:

- already generated by module;
- keywords field is not empty;
- manually protected;
- generated value is unchanged.

Rule, exclusion-list, or attribute changes affect new processing and `Force Regenerate`. Previously processed products remain `Skipped` in `Generate Only Once` mode.

## Product processing record

For each product, the module stores at least:

- product ID and store ID for traceability;
- status;
- last processing date;
- hash of relevant input data;
- result hash;
- last job ID;
- waiting or skip reason;
- last error.

Data is stored in module-owned tables created through Magento declarative schema.

## Dashboard

The dashboard displays:

- total products;
- Waiting for Product Data;
- Waiting for Product Attributes;
- Pending;
- Generated with Attribute Values;
- Generated without Eligible Attributes;
- Skipped;
- Manually Protected;
- Errors;
- active Category and Attribute Set rule counts;
- latest job date, duration, and status;
- recent warnings and errors.

Clicking a Waiting status opens products with these columns:

```text
SKU | Product | Missing Description | Missing Image | Missing Attributes | Updated At
```

Dashboard actions:

- Generate Missing Keywords;
- Regenerate Selected Products;
- Regenerate All;
- Force Regenerate;
- Preview;
- Refresh Statistics;
- Reindex Catalog Search.

## Preview

Preview does not modify the product and uses the same service logic as real generation. It displays:

```text
Product Name
Generated from Name
Included Filterable Attribute Values
Excluded Attribute Values and Reasons
Attribute Set Additions
Category Additions
Manual Synonyms
Missing Required Data
Matched Rules
Final Keywords
Warnings
```

## Jobs and bulk processing

Bulk processing does not run in a single Admin HTTP request. It creates a job and processes products in controlled batches through Magento cron or a message queue.

A job contains:

- source: Admin, CLI, cron, or automatic processing;
- operation type and initiating administrator;
- start and finish time;
- Pending, Running, Completed, Completed with Errors, or Failed status;
- found, processed, changed, unchanged, skipped, waiting, and failed product counts.

CLI supports initial processing, missing-value processing, and explicit full regeneration.

## Operational and audit logs

The operational log records what the generator did to products. The audit log records who created, changed, enabled, disabled, or deleted a rule, changed configuration, or started an operation.

A detailed entry can include:

- SKU and product ID;
- previous and new values;
- included and excluded attribute values;
- applied rules;
- result and waiting or skip reason;
- error and processing time.

Log settings:

- detailed logging;
- 30, 60, or 90-day retention;
- automatic cleanup;
- maximum detailed entry count;
- logging unchanged products;
- CSV export;
- manual deletion with ACL and confirmation.

## OpenSearch indexing

After changing `keywords`, the module uses Magento's standard `catalogsearch_fulltext` indexing mechanism.

A bulk job does not run a full reindex after every product. Reindexing runs once after batch processing or changes are left to the indexer in schedule mode.

`Search Weight = 2` is not Magento's highest search weight. Before production, compare it with the weights of `name`, `sku`, `description`, and `short_description`, and test relevance using real search queries.

## Languages and scope

All module source strings are in English. Serbian Latin translations are provided through:

```text
i18n/sr_Latn_RS.csv
```

Serbian text is not hardcoded in PHP, XML, JavaScript, or PHTML files.

Because `keywords` is global, a product cannot have a separate value per Store View. A shared value may contain both Serbian and English terms.

The default product-name source is the `Default Values` scope. A future option may include names from selected Store Views in the shared global value.

## ACL and access

```text
Keywords Generator
├── Dashboard
├── Rules
│   ├── View
│   ├── Save
│   └── Delete
├── Generate Keywords
├── Force Regenerate
├── Logs
│   ├── View
│   ├── Export
│   └── Delete
├── Reindex Search
└── Configuration
```

Initially, only an Admin role with `All / Full Access` can use the module. Other roles receive no automatic access, but individual resources can later be assigned through Magento Role Resources.

All data-changing Admin operations use POST, a Magento form key, ACL validation, and confirmation for risky bulk actions.

## Admin pages

- Dashboard;
- Rules;
- Jobs;
- Logs;
- Configuration.

## Technical principles

- Magento dependency injection without direct ObjectManager use;
- service contracts for business logic;
- repositories and ResourceModels for data access;
- `db_schema.xml` for module tables;
- separate generator, normalizer, attribute eligibility, readiness, rule matcher, job processor, and logger services;
- identical logic for Preview, automatic processing, and bulk processing;
- idempotent processing and protection against concurrent processing;
- transactions and locking where required;
- PHP strict types and Magento coding standards;
- no Magento core modifications.

## Acceptance criteria

- Generates expected `keywords` from the product name and eligible sources.
- Uses only `Filterable (with results)` attribute values.
- Never uses `boja_all`, `energetski_razred_all`, or other excluded codes.
- Adds attribute values without attribute labels.
- Assigns an accurate Waiting status when required product data is missing.
- Does not leave products without eligible attributes waiting indefinitely.
- Applies Category and Attribute Set rules by priority.
- Does not store duplicates or empty elements.
- Generate Only Once skips previously processed products.
- Preview makes no data changes.
- Dashboard, jobs, and logs provide an accurate processing trail.
- Access is initially limited to Full Access Admin.
- Admin UI works in English and Serbian Latin.
- OpenSearch receives changes through Magento indexing.
- Manual values are not overwritten without an explicit mode or Force Regenerate action.

## Information required before installation and runtime verification

- Magento 2 and PHP versions;
- Magento Open Source or Adobe Commerce;
- module vendor and name;
- `keywords` backend type and maximum length;
- catalog size;
- Update on Save or Update by Schedule mode;
- RabbitMQ availability;
- batch size and log-retention policy;
- final readiness requirements per Attribute Set.

## Installation and commands

The Composer package is `mb/module-product-keywords` and the Magento module is `MB_ProductKeywords`. Install it through a Composer repository or copy it to `app/code/MB/ProductKeywords`, then run from the Magento root:

```bash
bin/magento module:enable MB_ProductKeywords
bin/magento setup:upgrade
bin/magento cache:clean
```

CLI generation:

```bash
# Create an asynchronous job
bin/magento mb:product-keywords:generate

# Process batches immediately
bin/magento mb:product-keywords:generate --sync

# Force-regenerate one product
bin/magento mb:product-keywords:generate --force --product-id=123 --sync
```

Magento cron must run regularly. When `Automatically Reindex Catalog Search = No`, a completed job invalidates `catalogsearch_fulltext`; the schedule indexer or an administrator performs the reindex.

## Shortcode `{category}` — Srpski

U polju **Custom Keywords** za Category ili Attribute Set pravilo možete koristiti `{category}`. Primer: `akcija, {category}`. Zamenjuje se nazivom prve krajnje dodeljene kategorije proizvoda (npr. `Televizori 40 - 50 inča`), a ne kategorije iz pravila. Dodeljeni roditelj se izostavlja ako je dodeljen i njegov potomak. Više grana se poredi po redosledu pozicija od korena, uz ID kao razrešenje jednakih pozicija. Sistemski i store koreni se izostavljaju. Koristi se naziv iz podrazumevanog scope-a, jer je `keywords` globalan. Ako nema kategorije, shortcode se uklanja. Pravilo i dalje mora odgovarati proizvodu. Preview prikazuje zamenjenu vrednost; postojeći rezultati zahtevaju eksplicitni Force Regenerate.

## `{category}` shortcode — English

Use `{category}` in **Custom Keywords** of a Category or Attribute Set rule, for example `sale, {category}`. It expands to the first terminal assigned product category, not the rule target category. Assigned ancestors are excluded when a descendant is also assigned. Branches follow tree position order from the root, with category ID breaking position ties. System and store roots are excluded. Default-scope names are used because `keywords` is global. With no category the token is removed. The rule must still match the product. Preview displays the expansion; existing generated values require explicit Force Regenerate.

## Obrada znakova / Symbol handling

Znak `"` postaje ` inča,`, a `( ) ® ° © º` postaju razdvajači (zarezi). Prazne stavke, dupli zarezi i ponovljene vrednosti se uklanjaju. Primer: `43" (109 cm)` → `43 inča, 109 cm`. Važi za sve izvore, uključujući naziv iz `{category}`. Izvorni nazivi se ne menjaju. Postojeće ključne reči zahtevaju Force Regenerate.

The `"` character becomes ` inča,`; `( ) ® ° © º` become comma separators. Empty entries, duplicate commas and repeated values are removed. Example: `43" (109 cm)` → `43 inča, 109 cm`. Applies to all sources, including the expanded `{category}` name. Source names are unchanged. Existing keywords require Force Regenerate.

## Screenshots

The module on the Stagento installation. Screenshots show the settings and data used on that installation.

### Navigation

![Navigation](docs/screenshots/navigation.png)

### General settings

![General settings](docs/screenshots/general.png)

### Readiness settings

![Readiness settings](docs/screenshots/readiness.png)

### Processing and logging

![Processing and logging](docs/screenshots/processing-logging.png)

### Attribute set rule

![Attribute set rule](docs/screenshots/rules.png)

### Keyword jobs

![Keyword jobs](docs/screenshots/keyword-jobs.png)

### Product statuses — overview

![Product statuses — overview](docs/screenshots/product-statuses-1.png)

### Product statuses — waiting for data

![Product statuses — waiting for data](docs/screenshots/product-statuses-2.png)

### Product statuses — skip reasons

![Product statuses — skip reasons](docs/screenshots/product-statuses-3.png)

### Generation log

![Generation log](docs/screenshots/product-logs.png)

### Product keywords

![Product keywords](docs/screenshots/keywords-1.png)

### Product keywords — continued view

![Product keywords — continued view](docs/screenshots/keywords-2.png)

## Changes in version 1.0.2

- Settings moved to **Stores → Configuration → Extensions → Product Keywords Generator**.
- Added **Excluded Attribute Sets** immediately after **Excluded Attribute Codes**, with multiple selection support.
- Products in selected sets are skipped during regular generation, **Force Regenerate**, and **Preview**. Existing keywords and manual protection are preserved.
- An empty selection excludes no attribute sets. Skips during generation are recorded in the log.
- Updated Serbian translations and documentation.

## Changes in version 1.0.1

- New keyword order: full product name → `model` attribute value → model without spaces → remaining terms and values in their existing order.
- The `model` attribute is included even when it is not filterable. Empty values are skipped and duplicates are removed.
- Example: `BEKO UGRADNI KOMBINOVANI FRIŽIDER BCNE 400 E40SN, BCNE 400 E40SN, BCNE400E40SN, BEKO, UGRADNI, KOMBINOVANI, FRIŽIDER, BCNE, 400, E40SN`.
- The Rules form displays the appropriate selector for **Rule Type**: **Category** lists all categories and subcategories across all trees; **Attribute Set** lists all product attribute sets.
- Both selectors support search and multiple selections. The category tree supports every subcategory level.
- **Apply to Child Categories** is displayed only for category rules.
- Existing category and attribute set rules, `{category}`, and diacritic handling remain unchanged.

For previously processed products in **Generate Only Once** mode, apply the new order using **Force Regenerate**. Existing readiness checks and manual product protection still apply.
