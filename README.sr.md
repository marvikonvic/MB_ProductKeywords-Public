# Product Keywords Generator for Magento 2

![MB Product Keywords - Generišite ključne reči za pretragu kataloga u Magentu 2](docs/images/readme-banner-sr.png)

![Version 1.0.2](https://img.shields.io/badge/version-1.0.2-blue)
![Magento 2.4.7-p3 tested](https://img.shields.io/badge/Magento-2.4.7--p3%20tested-orange)
![PHP 8.1-8.4](https://img.shields.io/badge/PHP-8.1--8.4-777BB4)

**Srpski** · [English](README.md)

Magento 2 modul automatski generiše sadržaj postojećeg globalnog product atributa `keywords` radi poboljšanja interne kataloške pretrage preko OpenSearch-a.

Modul koristi naziv proizvoda, dozvoljene vrednosti filterable atributa, Category pravila, Attribute Set pravila i ručno definisane sinonime. Podržava Preview, readiness proveru, kontrolisanu masovnu obradu, dashboard, operativni log i audit log.

Javna dokumentacija i snimci ekrana modula.

## Sadržaj

- [1. O modulu](#product-keywords-generator-for-magento-2)
- [2. Šta je novo](#2-šta-je-novo)
- [3. Ključne funkcije, tehnologije, preduslovi i kompatibilnost](#3-ključne-funkcije-tehnologije-preduslovi-i-kompatibilnost)
  - [3.1 Zašto je modul koristan za timove za katalog?](#31-zašto-je-modul-koristan-za-timove-za-katalog)
  - [Ključne funkcije](#ključne-funkcije)
  - [Tehnologije](#tehnologije)
  - [Preduslovi](#preduslovi)
  - [Kompatibilnost](#kompatibilnost)
- [7. Upotreba](#7-upotreba)
- [8. Konfiguracija](#8-konfiguracija)
- [9. Snimci ekrana](#9-snimci-ekrana)
  - [Navigacija](#navigacija)
  - [Opšta podešavanja](#opšta-podešavanja)
  - [Provera spremnosti](#provera-spremnosti)
  - [Obrada i logovanje](#obrada-i-logovanje)
  - [Pravilo za atribut set](#pravilo-za-atribut-set)
  - [Poslovi generisanja](#poslovi-generisanja)
  - [Statusi proizvoda — pregled](#statusi-proizvoda--pregled)
  - [Statusi proizvoda — čekanje na podatke](#statusi-proizvoda--čekanje-na-podatke)
  - [Statusi proizvoda — razlozi preskakanja](#statusi-proizvoda--razlozi-preskakanja)
  - [Log generisanja](#log-generisanja)
  - [Ključne reči na proizvodu](#ključne-reči-na-proizvodu)
  - [Ključne reči — nastavak prikaza](#ključne-reči--nastavak-prikaza)
- [11. Dokumentacija](#11-dokumentacija)

## 2. Šta je novo

Verzija modula 1.0.2 dodaje izuzimanje atribut setova i premešta konfiguraciju u Admin odeljak Extensions.

## 3. Ključne funkcije, tehnologije, preduslovi i kompatibilnost

### 3.1 Zašto je modul koristan za timove za katalog?

Timovi za katalog mogu da poboljšaju internu pretragu i vide kojim proizvodima nedostaju podaci za generisanje ključnih reči.

### Ključne funkcije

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

### Tehnologije

Magento Catalog, EAV atributi, Magento cron za pozadinske poslove i OpenSearch indeksiranje kataloga.

### Preduslovi

| Komponenta | Zahtev |
|---|---|
| Magento | Magento 2 instalacija sa standardnim Catalog, CatalogSearch, Backend, Config, Cron, EAV i UI modulima. Testirano na **2.4.7-p3**. |
| PHP | **8.1–8.4**, uz izbor verzije kompatibilne sa konkretnom Magento instalacijom. Staging testiranje je potvrđeno na **8.3.33**. |
| PHP ekstenzije | Standardne Magento PHP ekstenzije, uključujući `mbstring` za obradu ključnih reči. |

| Ciljni atribut | Postojeći product atribut sa kodom `keywords`. |
| Cron | Aktivan Magento cron za asinhrone poslove i redovnu obradu. |
| Kataloška pretraga | Podešena Magento kataloška pretraga i indeksiranje; modul je namenjen generisanju ključnih reči za pretragu preko OpenSearch-a. |
| Administracija | Admin nalog sa odgovarajućim ACL dozvolama za podešavanja i funkcije modula. |

Potvrđeno testno okruženje za **v1.0.2**: **Magento 2.4.7-p3 / PHP 8.3.33**. Navedeni PHP raspon nije tvrdnja da je svaka kombinacija Magento i PHP verzije testirana.

### Kompatibilnost

Verzija 1.0.2 testirana je na stagingu uz Magento **2.4.7-p3** i PHP **8.3.33**. Dokumentovani PHP opseg je 8.1–8.4, u skladu sa zahtevima konkretne Magento verzije.

## 7. Upotreba

Koristite Preview da proverite generisane ključne reči i razloge statusa spremnosti ili preskakanja pre pokretanja masovne obrade. Pogledajte [primere i tok obrade](docs/product-guide.sr.md#sr-primeri).

## 8. Konfiguracija

Podešavanja su u **Stores → Configuration → Extensions → Product Keywords Generator**. Pogledajte [pravila kategorija i atribut setova](docs/product-guide.sr.md#sr-category-i-attribute-set-pravila) za prioritete pravila i primere izraza.

## 9. Snimci ekrana

Prikaz modula na Stagento instalaciji. Snimci prikazuju konkretna podešavanja i podatke sa te instalacije.

### Navigacija

![Navigacija](docs/images/navigation.png)

### Opšta podešavanja

![Opšta podešavanja](docs/images/general.png)

### Provera spremnosti

![Provera spremnosti](docs/images/readiness.png)

### Obrada i logovanje

![Obrada i logovanje](docs/images/processing-logging.png)

### Pravilo za atribut set

![Pravilo za atribut set](docs/images/rules.png)

### Poslovi generisanja

![Poslovi generisanja](docs/images/keyword-jobs.png)

### Statusi proizvoda — pregled

![Statusi proizvoda — pregled](docs/images/product-statuses-1.png)

### Statusi proizvoda — čekanje na podatke

![Statusi proizvoda — čekanje na podatke](docs/images/product-statuses-2.png)

### Statusi proizvoda — razlozi preskakanja

![Statusi proizvoda — razlozi preskakanja](docs/images/product-statuses-3.png)

### Log generisanja

![Log generisanja](docs/images/product-logs.png)

### Ključne reči na proizvodu

![Ključne reči na proizvodu](docs/images/keywords-1.png)

### Ključne reči — nastavak prikaza

![Ključne reči — nastavak prikaza](docs/images/keywords-2.png)

## 11. Dokumentacija

- [Vodič za modul](docs/product-guide.sr.md)
- [Istorija verzija](docs/changelog.sr.md)
- [Javni changelog](CHANGELOG.md)
