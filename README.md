# Salt Edge PISP Test

Laravel 12 alapú alkalmazás a [Salt Edge Payment Initiation Service (PISP)](https://www.saltedge.com/) API integráció teszteléséhez. A projekt lehetővé teszi ügyfelek létrehozását, fizetések indítását, szolgáltatók és sablonok böngészését, valamint a Salt Edge callback-ek kezelését.

## Architektúra áttekintés

```
app/
├── Http/
│   ├── Controllers/       # CRUD controllerek (Customer, Payment, Provider, stb.)
│   └── Middleware/         # VerifySaltEdgeCallback - callback aláírás ellenőrzés
├── Models/                # Eloquent modellek (Customer, Payment, PaymentCallback)
└── Services/              # Üzleti logika (SaltEdgeService, CallbackVerifier)
config/
└── saltedge.php           # Salt Edge konfiguráció
routes/
└── web.php                # Összes route definíció
```

## Modellek és kapcsolatok

| Modell | Leírás | Kapcsolatok |
|--------|---------|-------------|
| **Customer** | Helyi ügyfél rekord + Salt Edge `customer_id` | `hasMany(Payment)` |
| **Payment** | Fizetés adatok (összeg, deviza, provider, sablon, státusz) | `belongsTo(Customer)`, `hasMany(PaymentCallback)` |
| **PaymentCallback** | Immutábilis audit log a Salt Edge callback-ekről | `belongsTo(Payment)` |

A `payment_attributes` mező JSON-ként tárolja a sablon-specifikus fizetési adatokat (pl. IBAN, név, közlemény). A `PaymentCallback` rekordoknak csak `created_at` mezőjük van - ezek megváltoztathatatlan audit bejegyzések.

Kaszkád törlés: Customer törlése törli a fizetéseit, fizetés törlése törli a callback-jeit.

## Controllerek

| Controller | Főbb műveletek |
|------------|----------------|
| **CustomerController** | Ügyfelek listázása, létrehozása (Salt Edge API-n keresztül), részletek megjelenítése a fizetési előzményekkel |
| **PaymentController** | Fizetések listázása, indítása (dinamikus sablon-mezőkkel), részletek + callback történet, fizetés duplikálása teszteléshez |
| **ProviderController** | Szolgáltatók listázása (szűrhető országkód és PISP támogatás szerint) |
| **PaymentTemplateController** | Fizetési sablonok listázása, részletek JSON-ként (az AJAX form builder használja) |
| **CallbackController** | `success`, `failure`, `notify` callback-ek fogadása a Salt Edge-től |

## Service réteg

### SaltEdgeService

Központi szolgáltatás az összes Salt Edge API kommunikációhoz (`app/Services/SaltEdgeService.php`):

- **Customer műveletek**: `createCustomer()`, `listCustomers()`
- **Payment műveletek**: `createPayment()`, `showPayment()`, `refreshPayment()`
- **Provider műveletek**: `listProviders()`, `showProvider()`
- **Template műveletek**: `listPaymentTemplates()`, `getPaymentTemplate()`

Hitelesítés: `App-id` + `Secret` headerek. LIVE módban RSA-SHA256 aláírást is generál (`Signature` header).

### CallbackVerifier

A Salt Edge által küldött callback-ek aláírásának RSA-SHA256 ellenőrzése (`app/Services/CallbackVerifier.php`). Fejlesztési környezetben, ha nincs publikus kulcs konfigurálva, átenged minden callback-et.

## Middleware

### VerifySaltEdgeCallback

A `/callbacks/*` route-okra alkalmazott middleware (`app/Http/Middleware/VerifySaltEdgeCallback.php`). Ellenőrzi a `Signature` header jelenlétét és a `CallbackVerifier`-en keresztül validálja az aláírást. Érvénytelen aláírás esetén `401` JSON választ ad.

## Route-ok

| Method | URI | Leírás |
|--------|-----|--------|
| GET | `/` | Átirányítás `/customers`-re |
| GET/POST | `/customers[/create]` | Ügyfél CRUD |
| GET | `/customers/{customer}` | Ügyfél részletek fizetési előzményekkel |
| GET/POST | `/payments[/create]` | Fizetés CRUD |
| GET | `/payments/{payment}` | Fizetés részletek callback történettel |
| GET | `/payments/{payment}/duplicate` | Fizetés duplikálása (átirányít a create formra kitöltött mezőkkel) |
| GET | `/payments/return` | Visszatérés a Salt Edge widgetből |
| GET | `/providers` | Szolgáltatók listája |
| GET | `/payment-templates[/{identifier}]` | Sablonok listája / részletek (JSON) |
| POST | `/callbacks/{success\|failure\|notify}` | Salt Edge callback végpontok (middleware-rel védve) |

## Adatbázis

SQLite az alapértelmezett adatbázis. Táblák:

- **customers** - `saltedge_customer_id` (unique), `identifier`
- **payments** - FK `customer_id`, `saltedge_payment_id` (unique), `provider_code`, `provider_name`, `template_identifier`, `amount`, `currency`, `payment_attributes` (JSON), `status`
- **payment_callbacks** - FK `payment_id`, `callback_type`, `payload` (JSON), csak `created_at`

## Konfiguráció (`config/saltedge.php`)

| Env változó | Leírás |
|-------------|--------|
| `SALTEDGE_API_URL` | API base URL (default: `https://www.saltedge.com/api/v6`) |
| `SALTEDGE_APP_ID` | Salt Edge alkalmazás azonosító |
| `SALTEDGE_SECRET` | Salt Edge titkos kulcs |
| `SALTEDGE_PRIVATE_KEY_PATH` | RSA privát kulcs útja (LIVE módhoz) |
| `SALTEDGE_PUBLIC_KEY_PATH` | RSA publikus kulcs útja (callback verifikációhoz) |
| `SALTEDGE_RETURN_URL` | Visszatérés URL a fizetés után |

A `bootstrap/app.php`-ban konfigurált proxy trust (X-Forwarded-* headerek) az ngrok / reverse proxy használat miatt szükséges.

## Telepítés

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate

# .env-ben kitölteni: SALTEDGE_APP_ID, SALTEDGE_SECRET, SALTEDGE_RETURN_URL

# Indítás
composer run dev    # Artisan server + queue + Pail logs + Vite egyszerre
```

## Fizetés folyamat

1. **Ügyfél létrehozása** - `CustomerController` a `SaltEdgeService`-en keresztül létrehozza az ügyfelet a Salt Edge-ben, majd menti az adatbázisba.
2. **Fizetés indítása** - A felhasználó kiválasztja a providert és sablont. A sablon mezőit a `/payment-templates/{id}` JSON végpont adja, amit a frontend AJAX-szal tölt be. A `PaymentController` a `SaltEdgeService->createPayment()`-et hívja, ami visszaad egy `payment_url`-t.
3. **Fizetés widget** - A felhasználó átirányítódik a Salt Edge widgetjére.
4. **Visszatérés** - A widget után a felhasználó visszakerül a `/payments/return` oldalra.
5. **Callback-ek** - A Salt Edge POST kéréseket küld a `/callbacks/{success|failure|notify}` végpontokra. A middleware ellenőrzi az aláírást, a `CallbackController` menti a payload-ot és frissíti a fizetés státuszát.
