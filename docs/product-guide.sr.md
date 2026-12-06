# Vodič za Product Keywords Generator

[Srpski README](../README.sr.md)

- [Isključeni atribut setovi](#sr-iskljuceni-atribut-setovi)
- [Postojeći ciljni atribut](#sr-postojeci-ciljni-atribut)
- [Izvori ključnih reči](#sr-izvori-kljucnih-reci)
- [Primeri](#sr-primeri)
- [Product atributi](#sr-product-atributi)
- [Lista izuzetaka](#sr-lista-izuzetaka)
- [Category i Attribute Set pravila](#sr-category-i-attribute-set-pravila)
- [Predlozi bez veštačke inteligencije](#sr-predlozi-bez-vestacke-inteligencije)
- [Readiness provera i statusi](#sr-readiness-provera-i-statusi)
- [Proizvodi bez odgovarajućih atributa](#sr-proizvodi-bez-odgovarajucih-atributa)
- [Readiness režim prema Attribute Setu](#sr-readiness-rezim-prema-attribute-setu)
- [Preskakanje i režimi generisanja](#sr-preskakanje-i-rezimi-generisanja)
- [Evidencija proizvoda](#sr-evidencija-proizvoda)
- [Dashboard](#sr-dashboard)
- [Preview](#sr-preview)
- [Jobovi i masovna obrada](#sr-jobovi-i-masovna-obrada)
- [Operativni i audit log](#sr-operativni-i-audit-log)
- [OpenSearch indeksiranje](#sr-opensearch-indeksiranje)
- [Jezici i scope](#sr-jezici-i-scope)
- [ACL i pristup](#sr-acl-i-pristup)
- [Admin stranice](#sr-admin-stranice)
- [Tehnički principi](#sr-tehnicki-principi)
- [Kriterijumi prihvatanja](#sr-kriterijumi-prihvatanja)

<a id="sr-iskljuceni-atribut-setovi"></a>

## Isključeni atribut setovi

U podešavanjima modula, odmah posle **Excluded Attribute Codes**, polje **Excluded Attribute Sets** omogućava izbor više atribut setova. Proizvodi iz tih setova preskaču se pri generisanju, uključujući **Force Regenerate** i **Preview**. Postojeće ključne reči i stanje ručne zaštite ostaju sačuvani. Prazan izbor ne isključuje nijedan set. Izuzetak se proverava i za već kreirane poslove kada obrada stigne do proizvoda.

<a id="sr-postojeci-ciljni-atribut"></a>

## Postojeći ciljni atribut

Attribute code: `keywords`

<a id="sr-izvori-kljucnih-reci"></a>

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

Generator:

- Uklanja duplikate bez obzira na velika i mala slova
- Uklanja prazne elemente i višestruke zareze
- Čuva korisne oznake kao što su `32"`, `100Hz`, `4ms` i šifre modela
- Dodaje korisne varijante kao što su `32`, `100 Hz`, `4 ms` ili spojeni model
- Poštuje maksimalnu dužinu atributa
- Koristi stabilan redosled prema prioritetu pravila

<a id="sr-primeri"></a>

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

<a id="sr-product-atributi"></a>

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

<a id="sr-lista-izuzetaka"></a>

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

<a id="sr-category-i-attribute-set-pravila"></a>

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

<a id="sr-predlozi-bez-vestacke-inteligencije"></a>

## Predlozi bez veštačke inteligencije

Modul može administratoru da predloži:

- filterable atribute koji još nisu iskorišćeni;
- najčešće vrednosti po Attribute Setu;
- spojene i razdvojene varijante modela;
- vrednosti koje su već prisutne u nazivu;
- sinonime koje administrator može ručno definisati i odobriti.

Predlog ne menja proizvod dok ga administrator ne odobri, osim determinističkih vrednosti koje su već dozvoljene konfiguracijom.

<a id="sr-readiness-provera-i-statusi"></a>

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

<a id="sr-proizvodi-bez-odgovarajucih-atributa"></a>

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

<a id="sr-readiness-rezim-prema-attribute-setu"></a>

## Readiness režim prema Attribute Setu

Svaki Attribute Set može imati jedan od režima:

1. `Require Filterable Attributes` — sve konfigurisane obavezne vrednosti moraju biti popunjene.
2. `Use Filterable Attributes When Available` — koristi dozvoljene vrednosti ako postoje, ali njihov nedostatak ne blokira obradu. Ovo je podrazumevano.
3. `No Product Attributes Required` — obrada ne zahteva product attribute vrednosti.

Za setove kao što su frižideri, televizori i aparati za kafu administrator može uključiti stroži režim i izabrati obavezne attribute kodove.

<a id="sr-preskakanje-i-rezimi-generisanja"></a>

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

<a id="sr-evidencija-proizvoda"></a>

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

<a id="sr-dashboard"></a>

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

<a id="sr-preview"></a>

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

<a id="sr-jobovi-i-masovna-obrada"></a>

## Jobovi i masovna obrada

Masovna obrada ne radi u jednom Admin HTTP zahtevu. Kreira se job, a proizvodi se obrađuju u kontrolisanim batch-evima preko Magento crona ili message queue sistema.

Job sadrži:

- izvor: Admin, CLI, cron ili automatska obrada;
- tip operacije i administratora koji ju je pokrenuo;
- vreme početka i završetka;
- Pending, Running, Completed, Completed with Errors ili Failed status;
- broj pronađenih, obrađenih, izmenjenih, nepromenjenih, preskočenih, waiting i neuspešnih proizvoda.

CLI podržava početnu obradu, obradu nedostajućih vrednosti i eksplicitnu kompletnu regeneraciju.

<a id="sr-operativni-i-audit-log"></a>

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

<a id="sr-opensearch-indeksiranje"></a>

## OpenSearch indeksiranje

Nakon promene `keywords` vrednosti koristi se standardni Magento mehanizam za `catalogsearch_fulltext` indeks.

Masovni job ne pokreće puni reindex posle svakog proizvoda. Reindex se izvršava jednom nakon batch obrade ili se promene prepuštaju indexeru u schedule režimu.

`Search Weight = 2` nije najviša Magento težina. Pre produkcije treba uporediti težine `name`, `sku`, `description` i `short_description` atributa i testirati relevantnost na realnim upitima.

<a id="sr-jezici-i-scope"></a>

## Jezici i scope

Svi source stringovi modula su na engleskom. Srpski latinica se obezbeđuje kroz:

```text
i18n/sr_Latn_RS.csv
```

Srpski tekst se ne hardkoduje u PHP, XML, JavaScript ili PHTML datotekama.

Pošto je `keywords` globalan, proizvod nema različitu vrednost po Store View-u. Zajednička vrednost može sadržati srpske i engleske termine.

Podrazumevani izvor naziva je `Default Values` scope. Buduća opcija može uključiti nazive iz izabranih Store View-ova u zajedničku globalnu vrednost.

<a id="sr-acl-i-pristup"></a>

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

<a id="sr-admin-stranice"></a>

## Admin stranice

- Dashboard;
- Rules;
- Jobs;
- Logs;
- Configuration.

<a id="sr-tehnicki-principi"></a>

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

<a id="sr-kriterijumi-prihvatanja"></a>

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
