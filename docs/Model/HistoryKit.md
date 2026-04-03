# # HistoryKit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**created_at** | **\DateTime** | Listák (ENSZ, EU, kiemelt közszereplő) ellenőrzés ideje | [optional]
**match** | **string** | Ha van találat valamelyik listán, akkor a találat értéke kerül ide. Lehet cégnév és személyek esetén is találat. Ha egy találatot whitelist-re teszük akkor is meg fog jelenni, csak az is_whitelisted értéke true lesz. | [optional]
**is_whitelisted** | **bool** | Ha volt találat valamelyik listán és a találat nincs whitelist-en akkor az értéke false, ha a találat whitelist-en van akkor az értéke true. | [optional]
**source** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
