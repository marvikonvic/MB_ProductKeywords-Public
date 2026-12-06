# Istorija verzija za Product Keywords Generator

[Srpski README](../README.sr.md)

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
