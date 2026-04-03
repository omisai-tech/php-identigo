# # Person

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**person_id** | **string** | Személy azonosítója | [optional]
**partner_id** | **string** | Ügyfél azonosítója | [optional]
**person_type** | **string** | Személy típusa (meghatalmazott / képviselő / tulajdonos / tényleges tulajdonos) | [optional]
**person_name** | **string** | Személy neve | [optional]
**person_id_type** | **string** | Azonosító okmány típusa. (csak adószám nélküli ügyfél esetén) | [optional]
**person_id_number** | **string** | Azonosító okmány száma (képviselő/meghatalmazott és tulajdonos esetén) | [optional]
**person_id_expiration** | **string** | Azonosító okmány lejárati dátuma (képviselő/meghatalmazott és tulajdonos esetén) | [optional]
**person_birth_name** | **string** | Születési név | [optional]
**person_birth_place** | **string** | Születési hely | [optional]
**person_birth_date** | **\DateTime** | Születési idő | [optional]
**person_mother_name** | **string** | Anyja neve (képviselő/meghatalmazott és tulajdonos esetén) | [optional]
**person_nationality** | **string** | Nemzetiség, 2 betűs országkód | [optional]
**person_nationality2** | **string** | Nemzetiség - kettős állampolgárság esetén, 2 betűs országkód | [optional]
**person_country** | **string** | Lakcím ország, 2 betűs országkód | [optional]
**person_address** | **string** | Lakcím további része | [optional]
**person_ownership_extent** | **string** | Tulajdoni hányad (tényleges tulajdonos esetén) | [optional]
**person_ownership_type** | **string** | Tulajdonosi érdekeltség jellege (tényleges tulajdonos esetén) | [optional]
**person_pep** | **bool** | Kiemelt közszereplő (tényleges tulajdonos esetén) | [optional]
**person_pep_by** | **string** | Kiemelt közszereplő kapcsolati típusa (tényleges tulajdonos esetén). IN_PERSON &#x3D; Kiemelt közszereplő, RELATIVE &#x3D; Kiemelt közszereplő közeli hozzátartozója, élettársa, FRIEND &#x3D; Kiemelt közszereplővel közeli kapcsolatban álló személy | [optional]
**person_pep_disable_check** | **bool** | Ne alkalmazzon automatikus magas besorolást ha kiemelt közszereplő a tényleges tulajdonos | [optional]
**person_pep_type** | **string** | Ha kiemelt közsszereplő - mely pont alapján? (tényleges tulajdonos esetén)  a) államfő, miniszterelnök, kormányfő, miniszter, miniszterhelyettes, államtitkár.  b) országgyűlési képviselő vagy hasonló jogalkotó szerv tagja, nemzetiségi szószóló.  c) politikai párt irányító szervének tagja, politikai párt vezető testületének tagja és tisztségviselője.  d) legfelsőbb bíróság, alkotmánybíróság és olyan magas rangú bírói testület tagja, melynek döntései ellen fellebbezésnek helye nincs, Alkotmánybíróság, ítélőtábla és Kúria tagja.  e) számvevőszék és a központi bank igazgatósági tagja, Állami Számvevőszék elnöke és alelnöke, a Monetáris tanács és a Pénzügyi Stabilitási Tanács tagja.  f) a nagykövet, az ügyvivő és a fegyveres erők magas rangú tisztviselője, rendvédelmi feladatokat ellátó szerv központi szervének vezetője és annak helyettese, valamint a Honvéd Vezérkar főnöke és a Honvéd vezérkar főnökének helyettesei.  g) többségi állami tulajdonú vállalatok igazgatási, irányító vagy felügyelő testületének tagja, a többségi állami tulajdonú vállalkozás ügyvezetője, irányítási vagy felügyeleti jogkörrel rendelkező vezető testületének tagja.  h) nemzetközi szervezet vezetője, vezető helyettese, vezető testületének tagja vagy ezzel egyenértékű feladatot ellátó személy. | [optional]
**person_owner_company** | **bool** | Cég tulajdonos (tulajdonos esetén). Abban az esetben van megadva, ha az ügyfél cég tulajdonosa nem természetes személy, hanem egy (magyar vagy külföldi) gazdasági társaság. | [optional]
**person_created_at** | **string** | Személy létrehozásának ideje | [optional]
**person_updated_at** | **\DateTime** | Személy utolsó módosításának ideje | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
