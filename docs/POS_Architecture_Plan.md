# POS System: Architecture Plan

Status: Draft v4, 16 October 2026 (development flow changed again: environment set up by hand because the kit's frontend is TypeScript, no conversion, and a plain JavaScript frontend that mirrors the kit's UI is written instead)

**Changes in v4.** The TypeScript to JavaScript conversion is dropped. Because the starter kit packages its frontend as TypeScript, it is no longer the base: the environment is set up by hand (new section 7.5, step 0, now inside this plan), and step 1 writes the frontend scripts and resources (`resources/js`) from scratch in plain ES6 JavaScript, mirroring the kit's UI. `components/ui` is written by hand, so the shadcn-vue CLI is not used. The POS layouts and theme follow as step 2. The kit stays as a read-only reference checkout.

A general-purpose point-of-sale system built with Laravel and Vue (Inertia), following the conventions of the `textbitz` and `textbitz_gate` projects.

---

## 1. Overview

### Goals

- A fast cashier terminal: scan or tap items, hold and resume tickets, split tenders, receipts.
- Cash control: shifts with an opening float, cash in and out, drawer count with variance, approvals.
- Back office: products, inventory, sales history, voids and refunds, reports.
- Permission-based access per module, with per-user extras on top of a role.
- A Master File for payment methods, tax rates and every dropdown value operations need.
- Demo data for showing the system to prospective clients.
- A consistent, non-generic UI that mirrors the Laravel Vue starter kit's look and structure, written in plain JavaScript, with design rules fixed in one theme file.

### Non-goals (for now)

- Offline operation. The POS is always online (decided; see section 2).
- Restaurant features (tables, kitchen display) and multi-branch inventory. Separate products on top of this one.
- Anything the client's accountant must decide (tax rates, accreditation). The system stores whatever the Master File says.

---

## 2. Decisions made

| Area                | Decision                                                                                                                                                                                                                                        |
| ------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Stack | Laravel 13, Inertia 3, Vue 3, Tailwind 4 and Vite, set up by hand without a starter kit (the kit packages its frontend as TypeScript). The official `laravel/vue-starter-kit` is checked out separately as a read-only reference for the UI and for copying PHP files. POS frontend code is plain JavaScript (ES6), written to mirror the kit's UI (sections 7.5 and 7.6) |
| Auth features | Configured by hand in `config/fortify.php`: password reset, profile updates and password updates are enabled for the login and settings screens. Registration, email verification, two-factor and passkeys are off. Password confirmation is available through Fortify's route and middleware, not a feature toggle |
| Development flow | Environment set up by hand (step 0), then the plain JavaScript frontend that mirrors the kit's UI (scripts and resources), then the POS layouts and theme, then the planned decisions (section 4) |
| UI base | Hand-written JavaScript mirror of the kit's shell (inset sidebar, shadcn-vue style components on reka-ui, Sonner toasts, Wayfinder routes) plus a custom `TerminalLayout` for the cashier |
| Design rules        | `redesign-existing-projects` and `minimalist-ui` from taste-skill, adapted for an operational app (section 7.4). The main taste-skill is for public pages only                                                                                  |
| Conventions         | Service classes with traits, the `Route::action` macro and enum, composables and the Main/Partials/Modals page layout copied from `Janinkerumio/textbitz` and `RaiJanin/textbitz_gate`, inside the starter kit's folder and tooling conventions |
| Connectivity        | Always online. Offline mode, local store and sync queue are dropped                                                                                                                                                                             |
| Users               | Roles (super admin, staff, cashier, inventory personnel) plus permissions granted directly to a single user                                                                                                                                     |
| Permissions package | `spatie/laravel-permission` (recommended and assumed)                                                                                                                                                                                           |
| Master File         | One module for payment methods, taxes, categories, units and reasons                                                                                                                                                                          |
| Money               | Integer cents everywhere. Formatting happens only at display time                                                                                                                                                                               |
| Idempotency         | Every checkout carries a `client_uuid`, so a double-tapped Pay button never creates two sales                                                                                                                                                   |
| Demo data           | Seeded only when `POS_DEMO_DATA=true`                                                                                                                                                                                                           |

## 3. Open decisions

1. **Brace style.** `textbitz` services use `if(` with braces on their own lines. `textbitz_gate` and the `textbitz` seeders use `if (` with the brace on the same line. The sale service and middleware are currently written in the first style, the seeders in the second.
2. **Price basis.** Philippine retail prices are usually VAT-inclusive. The first totals code assumed tax added on top. The Master File adds a per-tax `Price basis` (inclusive or exclusive). The default for demo and first clients is still to be confirmed.
3. **Install model.** One install per client (an `.env` flag is enough) or one install serving many clients (needs a store or tenant column and per-store flags).
4. **Staff role defaults.** Currently a proposal: view all sales, view products, view inventory, view reports.
5. **Hardware approach.** Cash drawers connected to a receipt printer use the browser Web Serial API to send the ESC/POS drawer pulse after a completed cash payment. The terminal can select serial speed and drawer kick pin. This requires a browser with Web Serial support and a printer exposed as a serial device; USB/network printers that are not serial devices need a local print bridge. Receipt printing remains browser initiated, and keyboard-wedge barcode scanners need no special integration.
6. **Icon set.** Lucide (the kit's default, kept for now) or Phosphor (what the design skills prefer).
7. **Font source.** Geist through the `bunny()` entry in `vite.config.js` (as in the kit) if Bunny Fonts carries it, otherwise `@fontsource`.
8. ~~**How to convert `components/ui`.**~~ Superseded 16 October 2026. There is no conversion any more: `components/ui` is written by hand in JavaScript as part of the frontend mirror (section 7.6). The CLI test stays on record as the reason the shadcn-vue CLI is not used: with `typescript: false` it rewrote the `cn` import to pull from an unrelated npm package named `cn` (adding that package and bumping `reka-ui` and `@lucide/vue` as side effects) and it crashed regenerating `sidebar`. If that experiment left changes behind in the developer's kit copy, revert them (`components.json`, `package.json`, the lockfile) before that copy is used as the reference.
9. **Route helpers.** Wayfinder (the kit's choice; it generates TypeScript files that the JavaScript imports, the only TypeScript left in the project) or Ziggy (plain JavaScript, the textbitz convention). Wayfinder is assumed in this plan. Decide before step 0, because the choice changes the packages and the read-layer fetch helper (section 7.3).

---

## 4. Roadmap

The development flow changed on 16 October 2026. The starter kit packages its frontend as TypeScript, so it cannot be the base. The environment is set up by hand for plain JavaScript (step 0, section 7.5), the frontend scripts and resources are written again as a mirror of the kit's UI (step 1), and the POS layouts and theme come after that (step 2), all before any POS feature.

Sizes are relative, not calendar estimates.

| Step                                   | Scope                                                                                                                                                                                   | Size   |
| -------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------ |
| 0. Environment by hand | Plain Laravel without a starter kit. Inertia, Vue, Tailwind 4, Vite, Fortify (password reset and account updates enabled; registration, verification, 2FA and passkeys off) and Wayfinder installed and configured manually for JavaScript. PHP and Blade files copied from the reference kit. Build and smoke test pass. Every command is listed in section 7.5 | Small to medium |
| 1. Plain JavaScript frontend (mirror of the kit) | Write `resources/js` from scratch in ES6: `app.js`, `lib`, composables, hand-written `components/ui`, the shell components, layouts, and the kit's auth and settings pages. Same look and behavior as the kit, no TypeScript (section 7.6) | Medium to large |
| 2. POS layouts and theme | On top of the mirror: `TerminalLayout`, the extra primitives (table, tabs, textarea, switch, alert-dialog, scroll-area, toggle-group, popover, command), the theme tokens, and the button and card variants (section 7.4) | Medium |
| 3. Authentication                      | Features are set in `config/fortify.php` in step 0, so there is nothing to build here. PIN login, `pos:create-admin` and the landing route move to step 4                                                  | None   |
| 4. Foundation (planned decisions)      | Migrations and models, route macro and enum, `module` middleware, `pos:create-admin`, PIN login and landing route, users and permissions, Master File, products and categories, seeders | Medium |
| 5. Core selling                        | Cashier terminal, cart composable, `SaleService` and traits, cash tender, receipt preview, sales list                                                                                   | Large  |
| 6. Cash control                        | Shifts and float, cash in and out, variance and manager approval, hold tickets, split tenders, void and refund records                                                                  | Large  |
| 7. Hardware, stock and reports         | Barcode scanner, receipt printer, cash drawer, stock movements, shift and end-of-day summaries                                                                                          | Medium |

Steps 0 and 1 come first so every file written afterwards is JavaScript from the start and nothing has to be converted later. The Master File and permissions sit in step 4 because selling depends on payment methods, tax rates and a logged-in user with the right access.

---

## 5. Architecture at a glance

```
Vue page (pages/<Feature>/Main.vue)
  -> composable (useCart, usePayment, useOptions ...)
    -> read layer: fetch helper with Wayfinder routes -> JSON routes (api.*)
    -> write layer: Inertia useForm / router -> redirect back()
    -> checkout: JSON endpoint that returns the receipt
      -> Controller (thin)
        -> FormRequest (validation)
          -> Service (static methods) + traits
            -> Models
```

Client and server stay separate. The cart is client state in `useCart`, but the server re-fetches prices and recomputes every total. The client's numbers are never trusted.

**Where it runs.** One Laravel application, one environment, one domain. The Vue code is not a separate app: Vite compiles it into `public/build`, and every page request goes to Laravel, which returns the `app.blade.php` shell carrying the Inertia page data. The browser then loads the compiled bundle from `public/build`. "Client and server stay separate" is about code and trust (client state versus server-owned totals), not about separate deployments.

- The `api.*` JSON routes live in `routes/client-api.php`, which `web.php` requires. They use the `web` middleware group, so they authenticate with the session cookie and a CSRF token. They are not in `routes/api.php` and do not use Sanctum tokens. There is no CORS and no separate API base URL.
- In production the build output is static files served from `public/`. No Node process runs at runtime, because the plan does not use server-side rendering.
- A queue worker and the scheduler, if used for jobs such as report emails, run as extra processes of the same codebase.
- A queued job on the server cannot reach a USB printer attached to the cashier's PC. Receipt printing therefore has to start from the browser on the terminal, which is part of the open hardware decision (section 3, item 5).
- A separate frontend and API would need token auth, CORS and two deployments, and would drop Inertia's server-driven pages and the route macro conventions. The textbitz client and server split existed for the offline-first mobile app, and offline is dropped here.

---

## 6. Backend

### 6.1 Folder layout

```
app/
├── Enums/InertiaControllerNames.php
├── Http/
│   ├── Controllers/        PosController, SalesController, SaleDetailsController,
│   │                       ProductsController, ShiftsController, ReportsController,
│   │                       UsersController, MasterFileController ...
│   ├── Middleware/EnsureModuleAccess.php
│   └── Requests/           CheckoutRequest, OpenShiftRequest, UserRequest ...
├── Models/                 Sale, SaleItem, Payment, Shift, Product, StockMovement,
│                           Category, Unit, Tax, PaymentMethod, Reason ...
├── Providers/AppServiceProvider.php   boot(): RouteMacroService::register(), Gate::before
└── Services/
    ├── Resolvers/RouteMacroService.php
    ├── Sale/               SaleService + SaleItems, SaleTotals, SalePayments,
    │                       SaleStock, SaleReceiptText
    ├── Shift/ShiftService
    ├── Inventory/InventoryService
    ├── Report/ReportService
    ├── User/               UserService + UserPermissions, UserCredentials
    └── MasterFile/         MasterFileService + MasterFileRules, MasterFileUsage

config/        permissions.php, pos.php, masterfile.php
routes/        web.php, auth.php, inertia-pages.php, client-api.php
database/seeders/   DatabaseSeeder, PermissionSeeder, UserSeeder, ProductSeeder,
                    DemoSalesSeeder (+ MasterFileSeeder)
```

### 6.2 Routing

`RouteMacroService` (copied from `textbitz`) registers two macros in `AppServiceProvider::boot()`:

- `Route::action($uri, $name)` is a controller-backed page route. It looks `$name` up in `InertiaControllerNames` and routes a `GET` to that controller's `index` method.
- `Route::page($uri, $page)` is a controller-less page route that renders `"{$page}/Main"` directly.

One name ties the layers together:

```
Route::action('/sales', 'Sales') -> enum case Sales -> SalesController@index -> pages/Sales/Main.vue
```

The starter kit already has a built-in `Route::inertia()` that does what `Route::page` does, so `Route::page` can be dropped and only `Route::action` kept.

Both macros return the route, so middleware chains on:

```php
Route::action('/sales', 'Sales')->middleware('module:sales');
Route::post('/sales/{id}/void', [SalesController::class, 'void'])->middleware('can:sales.void');
```

`tryFrom()` returns null for a name missing from the enum, so a typo fails with a null-method error. That matches the original behavior.

Route files:

| File                | Purpose                                                                               |
| ------------------- | ------------------------------------------------------------------------------------- |
| `web.php`           | Landing route, then requires the files below                                          |
| `auth.php`          | Login, logout, PIN login                                                              |
| `inertia-pages.php` | Page routes inside `Route::middleware('auth')->name('app.')->group(...)`              |
| `client-api.php`    | JSON read layer under `api.` and the Inertia write layer; checkout is a JSON endpoint |

Planned page routes:

| Route                           | Enum case          | Module middleware                     |
| ------------------------------- | ------------------ | ------------------------------------- |
| `/dashboard`                    | Dashboard          | none (landing depends on permissions) |
| `/pos`                          | Pos                | `module:pos`                          |
| `/sales`, `/sales/details/{id}` | Sales, SaleDetails | `module:sales`                        |
| `/products`                     | Products           | `module:products`                     |
| `/inventory`                    | Inventory          | `module:inventory`                    |
| `/shifts`                       | Shifts             | `module:shifts`                       |
| `/reports`                      | Reports            | `module:reports`                      |
| `/users`                        | Users              | `module:users`                        |
| `/masterfile`                   | MasterFile         | `module:masterfile`                   |
| `/settings`, `/profile`         | Settings, Profile  | `module:settings` for settings        |

The current enum has `Dashboard`, `Pos`, `Sales`, `SaleDetails`, `Products`, `Shifts`, `Reports`, `Settings` and `Profile`. `Inventory`, `Users` and `MasterFile` still need to be added.

Planned JSON endpoints: `api.options` (all active dropdown values in one call), `api.products.search`, `api.sales.held`, `api.sales.checkout`.

### 6.3 Service conventions (from `textbitz`)

- The service and its traits sit in one folder and namespace: `app/Services/Sale/`. Trait names carry the service prefix.
- All methods are static. The service uses its traits with `use SaleItems, SaleTotals, ...`.
- Flow mirrors the blast service: `processSaleRequest()` creates a draft record and returns an array, `postCheckout()` finishes it, and failures are reported, the sale is marked `failed`, and `['success' => false, 'message' => ...]` is returned.
- Status values are model constants (`Sale::STATUS_DRAFT`, `STATUS_COMPLETED`, `STATUS_FAILED`, `STATUS_VOID`).
- Client-facing ids go through `Hashids`. User-scoped data uses `initiateQuery()`. Shared data such as the product catalog does not (it uses `Product::query()`), because a store's products do not belong to one cashier.

Deliberate departures from the textbitz blast code:

- `DB::transaction()` around checkout and void, so sale, items, payments and stock commit together or not at all.
- `lockForUpdate()` on product rows, so two cashiers cannot sell the last unit at once.
- `client_uuid` lookup, so retries are idempotent.

### 6.4 Checkout flow

1. `processSaleRequest()`: resolve items from the database, compute totals, normalize payments, find the cashier's open shift, find or create the draft sale by `client_uuid`. A sale already completed for that uuid is returned as a duplicate.
2. `postCheckout()` inside a transaction: assert the tender covers the total, insert items, insert payments, deduct stock with a movement row, mark the sale completed.
3. On any error: report it, mark the sale `failed`, return the message.
4. `voidSale()`: only a completed sale can be voided. Restore stock, record who voided it and why.

### 6.5 Money and tax rules

- Integer cents. Percentages as basis points (1200 = 12%). Round half up.
- Discounts are not applied by the current checkout flow. Historical sale and item discount fields remain for existing records and reporting.
- Tax comes from the Master File `taxes` record on the product. Each sale item stores a snapshot of the tax name, rate and basis, so changing a rate never alters old receipts.
- Only cash can be overpaid and produce change. Card and e-wallet payments cannot exceed the total. This check reads `payment_methods.type`, not the method name.
- Receipt numbers must come from a locked counter table inside the checkout transaction. Counting today's sales is not race-safe, and `sales.receipt_no` needs a unique index.

### 6.6 Auth and landing route

After login, a user lands on a route chosen from their permissions, not a fixed dashboard:

```php
'landing' => [
    'reports.view'    => 'app.dashboard',
    'pos.access'      => 'app.pos',
    'products.manage' => 'app.products',
    'sales.view'      => 'app.sales',
],
```

`UserService::landingRoute()` returns the first match, or `app.no-access` for a user with no permissions. The login controller uses `redirect()->intended(...)`, so a page the user tried to open first is still honored. Every route name in the list must exist, including `app.no-access`.

**First super admin.** Registration is off, so a fresh install has no way to create the first account. `php artisan pos:create-admin` creates it: it asks for name, email and a password (at least 12 characters, typed hidden and never passed as an option), assigns the `super-admin` role, and refuses to run again once a super admin exists unless `--force` is given. On a hosted install (for example on Dokploy) run it once in the container's terminal after `migrate --seed`. That admin then creates every other user in the Users module. A public first-run setup page was rejected because anyone who reaches the URL before the owner could claim the system.

Fortify is installed by hand with password reset, profile updates and password updates enabled for the current login and settings pages. Registration, email verification, two-factor authentication and passkeys are off. Adding two-factor later means enabling the Fortify feature and writing its pages in JavaScript. Password confirmation is reused on sensitive actions such as changing tax rates or user permissions. Password reset relies on email, so for staff without one the super admin resets the password from the Users module. The cashier PIN login is a separate custom route with throttling, a lockout after repeated failures, and an idle lock on the terminal.

---

## 7. Frontend

### 7.1 Base: the Laravel Vue starter kit

The POS does not start from the official `laravel/vue-starter-kit` (reference checkout used for this step: commit `d282e817c6c2fa1bd475f7c42ea785ccfc67d0ab`; re-check before relying on the reference again). The kit packages its frontend as TypeScript, so the environment is set up by hand (section 7.5) and the same UI is written again in plain JavaScript (section 7.6). The kit stays as a read-only reference, and its PHP files can be copied. The kit brings Laravel 13, Inertia 3, Vue 3.5, Tailwind 4, TypeScript, reka-ui components in the shadcn-vue style (`components/ui`), Lucide icons, `vue-sonner` toasts, Wayfinder for generated route helpers, and Fortify auth with two-factor and passkeys. Its shell is `AppSidebarLayout`: an inset, collapsible sidebar with breadcrumbs, a user menu and dark mode.

|        | What happens                                                                                                                                                                                                                                                                        |
| ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Mirror | The sidebar shell, user menu, breadcrumbs, login and confirm-password pages, settings and appearance pages, Sonner toasts, dark mode and Wayfinder routes, all re-created in JavaScript with the kit's look and behavior |
| Change (while mirroring) | `AppSidebar.vue` builds its items from the user's permissions, grouped as Platform and Administration, without the kit's repository and docs links. `app.js` picks `TerminalLayout` for pages starting with `Pos/`. Button sizes, Card shadow and theme tokens are written into the new components directly (section 7.4), not patched afterwards |
| Add | Primitives the kit does not ship (table, tabs, textarea, switch, alert-dialog, scroll-area, toggle-group, popover, command), written by hand in JavaScript. A cashier PIN login route. The `Route::action` macro. `Money.vue`, `usePermissions`, `useOptions` and the other composables |

Where the kit differs from the textbitz conventions:

| textbitz                                                            | Starter kit                                                 | Decision                                                                  |
| ------------------------------------------------------------------- | ----------------------------------------------------------- | ------------------------------------------------------------------------- |
| Ziggy `route('api.x', id, false)`                                   | Wayfinder generated functions that return `{ url, method }` | Use Wayfinder for now (open decision, section 3 item 9). The read-layer fetch helper takes a Wayfinder route object |
| `Pages/`                                                            | `pages/` (lowercase)                                        | Use `pages/`. `Pos/Main.vue` still resolves from the name `Pos/Main`      |
| `Route::page` macro                                                 | Built-in `Route::inertia()`                                 | Drop `Route::page`, keep only `Route::action`                             |
| Plain JavaScript | TypeScript | Write the frontend again in JavaScript (ES6) as a mirror of the kit, no conversion (section 7.6) |
| `Main.vue` with `Partials/` and `Modals/`, composables, `services/` | Not prescribed                                              | Keep the textbitz structure inside the kit                                |

### 7.2 Folder layout

```
resources/js/
├── app.js          Inertia bootstrap, layout picker (Pos/ -> TerminalLayout)
├── pages/
│   ├── Pos/Main.vue          Partials/ ProductGrid, CartPanel    Modals/ PaymentModal
│   ├── Sales/Main.vue        Partials/ SaleList, SaleDetails     Modals/ VoidDialog
│   ├── Products/Main.vue     Inventory/Main.vue   Shifts/Main.vue   Reports/Main.vue
│   ├── Users/Main.vue        Partials/ UserList  Modals/ UserSheet
│   ├── MasterFile/Main.vue   Partials/ TypeList, MasterTable     Modals/ MasterSheet
│   ├── auth/, settings/      mirrored from the kit, plus PinLogin
│   └── errors/               Forbidden (403), NotFound (404)
├── layouts/        AppLayout, app/AppSidebarLayout and auth/AuthSimpleLayout (mirrored), TerminalLayout (no sidebar)
├── components/
│   ├── ui/         hand-written JavaScript primitives: the kit's set plus the added ones
│   ├── pos/        Money, ProductTile, CartLine, TenderRow, NumPad, StatusBadge
│   └── AppSidebar, NavMain, NavUser ...   mirrored from the kit
├── composables/    useCart, usePayment, useShift, useBarcodeScanner, useOptions,
│                   usePermissions, useConnection, useInfiniteScroll
├── actions/, routes/, wayfinder/    Wayfinder output (generated, stays TypeScript)
├── services/       client state modules
└── lib/, helpers/        (no types/ folder; JSDoc where a shape needs documenting)
```

### 7.3 Conventions

- A page's `Main.vue` only wires props, composables and partials together. Sections live in `Partials/`, dialogs and sheets in `Modals/`.
- Reads go through a small fetch helper that takes a Wayfinder route object. Writes that redirect use Inertia `useForm` and `router`. Checkout is JSON because the cashier needs the receipt data back, not a redirect.
- Permissions: `HandleInertiaRequests` shares the user's permissions and an `isSuperAdmin` flag. `usePermissions` exposes `can('inventory.view')`. The sidebar and buttons use it to hide what a user cannot use. This only hides the UI, and the server stays the source of truth.
- `useConnection` shows a "connection lost" banner and disables Pay. The cart stays on screen and checkout works again when the connection returns.
- All money is rendered by `Money.vue`, which formats integer cents with `Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' })` and uses tabular numerals.

### 7.4 Design system

The design rules come from the `Leonxlnx/taste-skill` repository (MIT). Its main skill, `design-taste-frontend`, says it is not for dashboards or app screens, so it is reserved for a public landing or welcome page if one is ever built. Two skills fit an operational app and are applied here: `redesign-existing-projects` (an audit of generic UI patterns, which describes the AI-generated demo well: an indigo accent, a default font, equal card grids) and `minimalist-ui` (warm monochrome, flat surfaces, pastel status colors). The others were judged by their declared scope and skipped: `high-end-visual-design` (agency-style motion), `industrial-brutalist-ui`, `brandkit` and the image-generation skills, `design-taste-frontend-v1`, `gpt-taste`, `stitch-design-taste`, `image-to-code`, and `full-output-enforcement` (about how code is generated, not how it looks).

The kit is already near-monochrome (near-black primary, neutral grays), so the generic look of the demo came from the added indigo accent and default styling, not from the kit.

| Area           | Decision                                                                                                                                                                                                                                                              |
| -------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Font           | Geist with Geist Mono for receipt numbers and barcodes. Loaded through Bunny Fonts. Weights 400, 500, 600. Sentence case, no all-caps headings                                                                                                                      |
| Numbers        | Tabular numerals on every amount, through `Money.vue`                                                                                                                                                                                                                 |
| Color          | One warm neutral family. Warm off-white background and off-black dark mode, never pure white or black. Near-black primary. No accent hue and no purple or blue gradient. Status uses pale backgrounds with dark text of the same hue (success, warning, danger, info) |
| White-label    | A client's brand color is one change to `--primary` and `--primary-foreground`                                                                                                                                                                                        |
| Surfaces       | 1px borders, no card shadows (`Card.vue` is written without `shadow-sm`), 8 px radius on containers and tighter on inner controls                                                                                                                                            |
| Badges         | Square-ish (`rounded-md`), sentence case, pastel. The two skills disagree on pill badges, and this follows the redesign skill                                                                                                                                         |
| Touch targets  | At least 44 px. `Button.vue` defines sizes `touch` (48 px) and `pay` (56 px) from the start. Product tiles at least 96 px tall. Numpad keys 56 px                                                                                                                                              |
| Press feedback | The base button styles include `active:scale-[0.98]` with `motion-reduce:active:scale-100`                                                                                                                                                                             |
| Sidebar        | Expanded labels by default, icon rail as an option, tooltips on the rail, drawer below the tablet breakpoint. All of this is in the kit and is mirrored in section 7.6                                                                                                                       |
| Dashboard      | Asymmetric, not four equal cards: today's sales large with an hourly bar chart, the other figures smaller. Back-office content capped at 1440 px                                                                                                                      |
| Modals         | Payment is a `Dialog` (needs focus). Void is an `AlertDialog` with a reason. Cash in and out, held tickets, and user and master file editing are `Sheet` slide-overs. Quantity edits are inline in the cart                                                |
| Loading        | Skeletons shaped like the final layout, not spinners                                                                                                                                                                                                                  |
| Empty states   | Composed, with a next step: empty cart, no held tickets, no sales today, no search results                                                                                                                                                                            |
| Error states   | Inline and direct: stock shortfall, tender mismatch, connection lost. No `window.alert`. No "Oops" and no exclamation marks                                                                                                                                           |
| Motion         | Press and hover feedback only, 150 to 200 ms, `transform` and `opacity` only, and honor reduced motion. No scroll-entry or staggered animations on operational screens                                                                                                |
| Density        | Operational screens stay dense. The skills' "double the whitespace" advice applies to back-office pages only                                                                                                                                                          |
| Icons          | Keep Lucide (kit default). Both skills discourage it as a default, but kit components use it internally and mixing sets breaks stroke consistency (open decision)                                                                                                     |
| Accessibility  | Skip link, semantic landmarks, visible focus (the kit's ring), `aria-expanded` on the sidebar control, custom 403 and 404 pages                                                                                                                                       |

The values live in `resources/css/pos-theme.css`, imported from `app.css` after Tailwind's imports. Fonts load through the `bunny()` entries in `vite.config.js`; Geist and Geist Mono both build successfully.

### 7.5 Environment setup by hand (step 0)

The kit packages its frontend as TypeScript: Vue files with `lang="ts"`, `tsconfig.json`, `vue-tsc`, TypeScript ESLint rules and a TypeScript `components.json`. Starting from it would mean carrying that tooling or tearing it out afterwards, so the project does not start from the kit. A plain Laravel application is set up by hand instead, and the kit is checked out next to it as a read-only reference.

This section is a runbook that works without an AI model. The Inertia v3, Wayfinder and Fortify commands were checked against their documentation on 16 October 2026 (sources at the end of the section). Anything marked **verify** was not checked, and the section says how to check it yourself. Versions, plugin options and CSS tokens come from the reference kit at the commit recorded in section 7.1, not from memory.

Commands are for a Unix shell (macOS, Linux, WSL or Git Bash). In Windows PowerShell, use `Copy-Item` for `cp` and `Select-String` for `grep`.

**A. Tools**

```bash
php -v && composer -V && node -v && npm -v
laravel --version || composer global require laravel/installer
```

Check that your PHP and Node versions meet what Laravel 13 and Vite require. Composer and npm print a clear error when they do not.

**B. Reference kit (outside the project folder)**

```bash
git clone https://github.com/laravel/vue-starter-kit.git kit-reference
cd kit-reference
git rev-parse HEAD          # record this commit in section 7.1
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate         # accept the prompt to create the SQLite file if asked
npm install
npm run build
php artisan serve --port=8001
cd ..
```

A clone has every Fortify feature, so ignore the screens for registration, email verification, two-factor and passkeys. List the scripts the kit defines with `composer run -l` and `npm run`.

**C. Project**

```bash
laravel new pos             # prompts: starter kit = none, then testing framework and database
cd pos
git status                  # if there is no repository yet: git init && git add -A && git commit -m "Fresh Laravel"
npm ls --depth=0            # shows what the skeleton already ships (vite, laravel-vite-plugin, tailwindcss, @tailwindcss/vite)
```

Run `laravel new --help` to see the flags that skip prompts (**verify** the flag names on your installer version).

**D. Backend packages and Inertia**

```bash
composer require inertiajs/inertia-laravel laravel/fortify laravel/wayfinder
php artisan inertia:middleware
```

Register the middleware in `bootstrap/app.php`:

```php
use App\Http\Middleware\HandleInertiaRequests;

->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
        HandleInertiaRequests::class,
    ]);
})
```

Replace `resources/views/app.blade.php` with the Inertia v3 root template. Copy the kit's small script that applies the saved appearance before paint from the reference's `app.blade.php` into the `<head>`:

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-inertia::head />
    </head>
    <body>
        <x-inertia::app />
    </body>
</html>
```

The older `@inertiaHead` and `@inertia` directives still work in v3 but have no SSR head fallback. Share the user and later the permissions in `HandleInertiaRequests::share()`, copying the kit's version from the reference.

**E. Fortify (reset and account settings; no registration/verification/2FA/passkeys)**

```bash
php artisan fortify:install
git status                  # review what it published
```

- Leave any already-applied two-factor or passkey migrations dormant; do not roll back shared migration history just because those features are disabled. On a fresh install, there is no need to publish or run optional 2FA/passkey migrations.
- In `config/fortify.php`, enable `Features::resetPasswords()`, `Features::updateProfileInformation()` and `Features::updatePasswords()`. Leave registration, email verification, two-factor and passkeys disabled. Password confirmation is not a feature toggle.
- In `app/Providers/FortifyServiceProvider.php`, `boot()`, register the views (add `use Inertia\Inertia;`):

```php
Fortify::loginView(fn () => Inertia::render('auth/Login'));
Fortify::confirmPasswordView(fn () => Inertia::render('auth/ConfirmPassword'));
Fortify::requestPasswordResetLinkView(fn () => Inertia::render('auth/ForgotPassword'));
Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/ResetPassword', $request->only('email', 'token')));
```

- Confirm `App\Providers\FortifyServiceProvider::class` is listed in `bootstrap/providers.php`.

Then copy the PHP behind the kit's settings pages (profile, password, appearance). Find what the kit has and the project lacks, and copy those files with `cp`:

```bash
for d in app routes config database tests; do diff -rq ../kit-reference/$d $d | grep "Only in ../kit-reference"; done
php artisan migrate
```

**F. Frontend packages**

```bash
node -e "const p=require('../kit-reference/package.json');console.log(p.dependencies,p.devDependencies)"
npm install vue @inertiajs/vue3 reka-ui @vueuse/core class-variance-authority clsx tailwind-merge vue-sonner tw-animate-css
npm install -D @vitejs/plugin-vue @inertiajs/vite @laravel/vite-plugin-wayfinder eslint eslint-plugin-vue prettier prettier-plugin-tailwindcss
```

- The first command prints the reference's versions. `npm install` takes the latest, so where the reference uses a different major version, install `name@version` instead.
- Also install the Lucide package for Vue that appears in that output.
- `grep -n "import" ../kit-reference/eslint.config.js` lists the ESLint helper packages the reference needs. Install them, except the TypeScript ones (`typescript-eslint`, `@vue/eslint-config-typescript`).
- Do not install `typescript`, `vue-tsc` or `@types/node`. Inertia 3 has a built-in HTTP client, so Axios is not needed.

**G. Config and stub files**

`vite.config.js`: the skeleton already has the Laravel and Tailwind plugins, so add the rest. Compare the result with the reference's `vite.config.ts`, in particular the plugin order and the Vue `transformAssetUrls` options (**verify**):

```js
import inertia from '@inertiajs/vite'
import tailwindcss from '@tailwindcss/vite'
import vue from '@vitejs/plugin-vue'
import { wayfinder } from '@laravel/vite-plugin-wayfinder'
import laravel from 'laravel-vite-plugin'
import { defineConfig } from 'vite'

export default defineConfig({
    plugins: [
        laravel({ input: ['resources/css/app.css', 'resources/js/app.js'], refresh: true }),
        tailwindcss(),
        inertia(),
        vue({ template: { transformAssetUrls: { base: null, includeAbsolute: false } } }),
        wayfinder({ formVariants: true }),
    ],
})
```

```bash
cp ../kit-reference/resources/css/app.css resources/css/app.css
ls -a ../kit-reference                  # find the eslint, prettier and editorconfig files
cp ../kit-reference/eslint.config.js ../kit-reference/.prettierrc .   # then remove the TypeScript parts from the ESLint config
npm pkg set scripts.lint="eslint ." scripts.format="prettier --write resources/"
```

`jsconfig.json` (editor support only; Vite's Laravel plugin already provides the `@` alias):

```json
{
  "compilerOptions": { "baseUrl": ".", "paths": { "@/*": ["resources/js/*"] } },
  "include": ["resources/js/**/*"]
}
```

Stub entry `resources/js/app.js`. In Inertia v3 the `@inertiajs/vite` plugin resolves pages from `./pages` and mounts the app:

```js
import { createInertiaApp } from '@inertiajs/vue3'

createInertiaApp()
```

Stub page `resources/js/pages/Welcome.vue`, and point the `/` route in `routes/web.php` at it with `Route::inertia('/', 'Welcome', ['message' => 'Hello']);` (**verify** that `Route::inertia` exists in your Inertia version with `php artisan route:list` after adding it):

```vue
<script setup>
defineProps({ message: { type: String, default: '' } })
</script>

<template>
  <h1>{{ message }}</h1>
</template>
```

**H. Smoke test**

```bash
php artisan wayfinder:generate --with-form
npm run build
php artisan route:list
php artisan test
php artisan serve           # in a second terminal: npm run dev, then open http://localhost:8000
```

- Wayfinder reads the current route table, so clear or rebuild any cached routes before `npm run build` on a server. It writes `resources/js/wayfinder`, `actions` and `routes`.
- Confirm no TypeScript crept in:

```bash
grep -rn 'lang="ts"' resources/js || echo "no TypeScript in .vue files"
ls tsconfig.json 2>/dev/null || echo "no tsconfig.json"
grep -n -E "typescript|vue-tsc" package.json || echo "no TypeScript packages in package.json"
```

`typescript` may still appear under `npm ls typescript` as a dependency of another package. That is fine as long as it is not in your own `package.json`.

**Done when** the smoke test passes and `package.json` has no TypeScript tooling. Commit `composer.lock` and `package-lock.json` in the project repository; this workspace currently has no Git repository, so commit status must be completed after one is initialized.

Not part of this step: PIN login, `pos:create-admin`, the route macro and the permission setup (including `composer require spatie/laravel-permission`). They stay in step 4.

**Sources for the commands.**

- Inertia v3 server-side setup: https://inertiajs.com/docs/v3/installation/server-side-setup
- Inertia v3 client-side setup: https://www.inertiajs.com/docs/v3/installation/client-side-setup
- Wayfinder: https://github.com/laravel/wayfinder
- Fortify: install with `composer require laravel/fortify` and `php artisan fortify:install`, then enable features in `config/fortify.php` and register views in `FortifyServiceProvider`. Confirmed from third-party guides only, so read the official Fortify documentation before relying on it.

### 7.6 Plain JavaScript frontend (mirror of the kit's UI)

The kit's frontend is TypeScript. Converting it is dropped (section 3, item 8 records why the shadcn-vue CLI could not do it cleanly). Instead, `resources/js` is written again from scratch in ES6, so that it looks and behaves like the kit and contains no TypeScript. The environment (Laravel, Inertia, Vite, Fortify, Wayfinder) is set up by hand in section 7.5, and none of it is TypeScript.

The kit becomes a reference, not a code base. Later kit releases are not merged in. Anything worth taking is copied over by hand.

Reference commit of the kit used for the mirror: `d282e817c6c2fa1bd475f7c42ea785ccfc67d0ab`.

**What is mirrored.** The reference kit's file list is the source of truth, minus the screens for features that are off (registration, email verification, two-factor, passkeys). List its files at the start of step 1 (`find resources/js -type f`) and mirror what exists, nothing more. The kit documents a sidebar layout and a header layout, and simple and split auth layouts. The POS mirrors the sidebar layout and the simple auth layout only.

| Area                  | Mirrored                                                                                                                                                                                                                         |
| --------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Entry | `app.js`: `createInertiaApp()`. In Inertia v3 the `@inertiajs/vite` plugin resolves `./pages` and mounts the app. Anything extra the reference's `app.ts` does (layout picker, theme initialization) is added through `createInertiaApp` options, checked against the Inertia docs. Vite and `app.blade.php` already point to `app.js` (section 7.5) |
| `lib` and composables | `lib/utils.js` (`cn` from `clsx` and `tailwind-merge`), `useAppearance`, `useCurrentUrl`, `useInitials`                                                                                                                          |
| Layouts               | `AppLayout` with `app/AppSidebarLayout`, `AuthLayout` with `auth/AuthSimpleLayout`                                                                                                                                               |
| Shell components      | `AppShell`, `AppContent`, `AppSidebar`, `AppSidebarHeader`, `AppLogo`, `Breadcrumbs`, `NavMain`, `NavFooter`, `NavUser`, `UserInfo`, `UserMenuContent`, `Heading`, `InputError`, `TextLink`, `AppearanceTabs`                      |
| `components/ui`       | Only the primitives those files import (typically button, input, label, checkbox, separator, avatar, breadcrumb, collapsible, dropdown-menu, tooltip, sheet, sidebar, skeleton, sonner, card, dialog). Derive the list from the imports |
| Pages                 | Login, forgot-password, reset-password and confirm-password; settings (profile, password, appearance); a dashboard placeholder. Error pages (403, 404) come in step 2                                                         |
| Generated             | `actions/`, `routes/` and `wayfinder/` from Wayfinder, imported by the JavaScript as the kit does                                                                                                                                              |

The file names above are the expected set. Where the reference kit differs, the kit wins.

For the temporary visual review, `/pos/preview?user=cashier` (also `admin` or `inventory`) displays the shell with a fake identity and fetches fixture data from a JSON route. The page also contains a collapsed primitive showcase for reviewing step 2. These routes and showcase are registered only in local/testing environments. Keep these until work starts on the POS core, then remove `routes/preview.php`, `resources/js/pages/Pos/Preview.vue` and `resources/js/components/PrimitiveShowcase.vue`.

**Order of work:**

1. Reference: the kit checked out separately at the recorded commit (section 7.5), outside this project, so its own UI can run beside the new one.
2. Environment: step 0 is done and the build passes with a stub page.
3. Write from the leaves up: `lib/utils.js`, composables, `components/ui` primitives (sidebar last), shell components, layouts, `app.js`, pages. The kit's file is open next to each new one, and nothing goes through a converter.
4. Side-by-side check against the reference kit: every page in light and dark mode, the sidebar expanded, collapsed to the icon rail and as a drawer below the tablet breakpoint, the sidebar keyboard shortcut, tooltips on the rail, the user dropdown menu, a toast, and the focus ring.
5. Check that no TypeScript crept in: no `tsconfig.json`, no `typescript`, `vue-tsc` or `@types/node` dependencies, and no `lang="ts"` or `import type` (search for both). Only Wayfinder's generated files are TypeScript.

**Writing rules:**

| Pattern                               | Rule                                                                                                                                                                                                                                                |
| ------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Script tag                            | `<script setup>`, never `lang="ts"`                                                                                                                                                                                                                 |
| Props                                 | Runtime declaration: `defineProps({ title: { type: String, required: true }, count: { type: Number, default: undefined } })`. Booleans declare `type: Boolean`                                                                                      |
| Emits                                 | Array form: `defineEmits(['close'])`                                                                                                                                                                                                                |
| Wrappers that only forward to reka-ui | Declare no props. Bind `$attrs` to the reka component so props and listeners reach it, and let reka's own declarations do the work. Wrappers that add their own props (`variant`, `size`) declare just those. Test each wrapper (see the risk below) |
| Variants                              | `cva` from `class-variance-authority` works unchanged. `Button` and `Badge` export their variants from an `index.js` beside the `.vue` file                                                                                                         |
| Shared shapes                         | A JSDoc `@typedef` only where it documents something (page props, a nav item). No `types/` folder                                                                                                                                                   |
| Routes                                | Import Wayfinder functions from `@/routes` and `@/actions`                                                                                                                                                                                          |
| Icons                                 | Lucide, as in the kit (open decision, section 3 item 6)                                                                                                                                                                                             |

**Risks of writing by hand.** The earlier pitfall, props silently lost by a type-stripping tool, no longer applies because nothing is converted. Two risks replace it:

- A mistyped runtime prop name fails the same quiet way (the value becomes a plain attribute). Open each primitive once with every variant and size it defines. For forwarding wrappers, check boolean shorthand, `v-model:open` and emitted events.
- The sidebar is the largest primitive (provider and context, saved open state, keyboard shortcut, mobile sheet, rail tooltips). It is written last and checked against the kit item by item.

**What is TypeScript:** only `resources/js/actions`, `resources/js/routes` and `resources/js/wayfinder` (Wayfinder output, generated, never hand-edited, importable from JavaScript because Vite compiles it). If Ziggy replaces Wayfinder (section 3, item 9), no TypeScript remains.

---

## 8. Data model

Planned tables (key fields only):

| Table                     | Key fields                                                                                                                                       |
| ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| `users`                   | name, email, password, `pin` (hashed), `is_active`                                                                                               |
| Spatie tables             | roles, permissions, model_has_roles, model_has_permissions, role_has_permissions                                                                 |
| `categories`              | name                                                                                                                                             |
| `units`                   | name, abbreviation                                                                                                                               |
| `taxes`                   | name, code, type, `rate_bps`, `is_inclusive`, `is_default`, `is_system`, `is_active`                                                             |
| `payment_methods`         | name, code, `type`, `requires_reference`, `opens_drawer`, `is_system`, `is_active`, `sort_order`                                                 |
| `reasons`                 | `type` (void, refund, cash_in, cash_out, stock_adjustment), name, `is_active`                                                                    |
| `products`                | category_id, unit_id, tax_id, name, barcode, `price` (cents), `track_stock`, `stock`, `is_active`                                                |
| `shifts`                  | user_id, status, `opening_float`, `expected_cash`, `counted_cash`, `variance`, opened_at, closed_at                                              |
| `cash_movements`          | shift_id, type (in or out), amount, reason_id, note                                                                                              |
| `sales`                   | uuid, receipt_no, shift_id, user_id, status, subtotal, discount_total, tax_total, total, tendered, change_due, voided_by, void_reason, voided_at |
| `sale_items`              | sale_id, product_id, name, unit_price, qty, discount, tax (plus tax name, rate and basis snapshot), line_total                                   |
| `payments`                | sale_id, payment_method_id (or method), amount, reference                                                                                        |
| `refunds`, `refund_items` | Own records with their own counter, never an edit on the sale                                                                                    |
| `stock_movements`         | product_id, sale_id, user_id, type (sale, void, restock, adjustment), qty                                                                        |
| `receipt_counters`        | Locked counters for receipt numbers                                                                                                              |

Sale statuses: `draft` (also used for held tickets), `completed`, `failed`, `void`.

---

## 9. Core flows

Modeled on Square, Odoo, Loyverse and Erply (references at the end).

**Start of day.** Cashier PIN login, then open a shift with an opening cash float.

**The sale.** Scan or tap items, optionally hold the ticket (a saved draft), tender (split until the balance is zero), then print or email the receipt.

**Split tender.** A sale stays a draft until its balance reaches zero. Each tender is a payment row tied to a cashier. A single full payment is supported first, partial card payments later.

**During the shift.** Void (reason and approval), refund (its own record and counter), cash in and out (amount and reason).

**End of shift and day.** The cashier counts the drawer. The system compares it with the expected cash (float plus cash sales net of change, plus cash in, minus cash out). A variance above a set limit needs someone holding `shifts.approve-variance`. The system provides ordinary shift and end-of-day summaries.

**Approvals.** A manager approval means a user holding the needed permission enters their PIN. A void needs `sales.void`, and a variance needs `shifts.approve-variance`.

---

## 10. Users and permissions

- A permission is `{module}.{action}`, for example `sales.void`.
- `config/permissions.php` is the single source for the seeder, the UI permission picker, the module middleware and the role defaults.
- A user's access is their role's permissions plus any permissions granted directly. A cashier with `inventory.view` granted directly gets the Inventory module with no change to their role.
- The super admin passes every check through `Gate::before(fn ($user) => $user->hasRole('super-admin') ? true : null)`. It returns `null`, not `false`, for everyone else.
- A super admin is not exempt from business rules. The frontend must treat the empty permission list of a super admin as "can do anything".

Modules and actions:

| Module                     | Actions                                                           |
| -------------------------- | ----------------------------------------------------------------- |
| pos                        | access, hold                                                      |
| sales                      | view, view-all, void, refund, reprint                             |
| products                   | view, manage                                                      |
| inventory                  | view, adjust                                                      |
| shifts                     | manage, cash-movement, approve-variance, view-all                 |
| reports                    | view, export                                                      |
| users                      | view, manage                                                      |
| masterfile                 | view, manage, taxes                                               |
| settings                   | manage                                                            |

Role defaults (starting points, editable per user):

| Role                | Defaults                                                                                           |
| ------------------- | -------------------------------------------------------------------------------------------------- |
| Super admin         | Everything                                                                                         |
| Cashier             | pos.access, pos.hold, sales.view, sales.reprint, shifts.manage, shifts.cash-movement               |
| Inventory personnel | products.view, products.manage, inventory.view, inventory.adjust                                   |
| Staff (proposed)    | sales.view-all, products.view, inventory.view, reports.view                                        |

`EnsureModuleAccess` (alias `module`, registered in `bootstrap/app.php`) lets a user in when they hold at least one permission of the module. Finer checks on single routes use Laravel's `can:`. Module access controls who can open a page, and the `can:` checks plus the checks inside `SaleService` control who can perform each action. Both layers are needed.

Guard rails: the last super admin cannot be removed or deactivated, a user cannot grant permissions they do not hold, users are deactivated and not deleted, and permission changes go to an audit log.

Some actions come in own and all versions (`sales.view` and `sales.view-all`). The permission only says who may see the data, and the controller query still has to scope a cashier to their own sales.

---

## 11. Master File module

Five record types managed from one screen:

| Master           | What it controls                                                                               |
| ---------------- | ---------------------------------------------------------------------------------------------- |
| Payment methods  | Behavior comes from `type` (cash, card, e-wallet, bank transfer, other), never from the name   |
| Taxes            | VAT, VAT-exempt, zero-rated and other taxes, with rate and inclusive or exclusive basis        |
| Categories       | Product grouping                                                                               |
| Units of measure | pc, kg, box and so on                                                                          |
| Reasons          | Void, refund, cash in, cash out and stock-adjustment reasons in one table with a `type` column |

Rules:

- Records used by past sales can be deactivated but never deleted. Built-in records (Cash, VAT) are locked against deletion.
- Sales snapshot what they used, so later edits never change old receipts.
- All active dropdown values load from one endpoint, `api.options`. It needs a login but not the `masterfile` permission, because a cashier needs payment methods without access to the module.
- Tax rates are data, not code. Rates and rules change, so each client's accountant should confirm the entries.
- Taxes have their own permission (`masterfile.taxes`) because a rate change changes every total.

Implementation: one `MasterFileController` with a `{type}` parameter validated against `config/masterfile.php`, a `MasterFileService` with traits (`MasterFileRules`, `MasterFileUsage`), and one `pages/MasterFile/Main.vue` whose form fields come from the config, with record editing in a `Sheet` slide-over. This takes some indirection in exchange for one screen instead of six near-identical CRUD pages.

---

## 12. Compliance

BIR compliance, statutory discounts, compliance journals, and X/Z readings are outside this system's scope and are not implemented.

---

## 13. Interface

Four screens were mocked up (in the planning conversation):

1. **Cashier terminal.** Full-width `TerminalLayout`. A top bar with store, shift status, connection and cashier. Barcode scan or search above category chips and a product grid. A cart on the right with quantity steppers, totals, Hold, Clear and a Pay button carrying the total.
2. **Payment.** Total due, tender tabs (card, cash, e-wallet), amount entry with quick amounts and a numpad, a list of applied payments, remaining balance, live change, and a Complete sale button that stays disabled until the balance is zero.
3. **Users.** A user list and a permission editor. Role permissions show locked, extra permissions granted directly to the user are highlighted, and ungranted permissions are dashed. The module picker reads from `config/permissions.php`.
4. **Master File.** A list of record types on the left and a table on the right (taxes shown), with Add, edit, lock icons on system rows, and a note that used records can only be deactivated.

The back-office pages (Products, Sales, Shifts, Reports) use the sidebar `AppLayout` with a permission-filtered sidebar.

The mockups used a neutral placeholder style. The real look follows the theme and rules in section 7.4: warm neutral surfaces, Geist with tabular figures, flat bordered cards, near-black primary buttons, pastel status badges and 44 px minimum touch targets.

---

## 14. Demo data

Enabled with `POS_DEMO_DATA=true` (never on a real client install, since the demo users have known passwords). Run on a fresh database: `php artisan migrate:fresh --seed`.

- Roles and permissions always seed from `config/permissions.php`.
- Five demo users with password `password` and PINs: a super admin, two cashiers (one with extra `inventory.view`), an inventory user and a staff user.
- Fourteen products in four categories with barcodes, tax and starting stock.
- Six days of closed shifts per cashier with 8 to 15 sales each (cash, card, e-wallet and split payments, about 4% voids, some drawer variance), plus an open shift today with a held ticket.
- Plain PHP only, no Faker, so it also runs where dev dependencies are missing. Money math follows the real `SaleTotals` rules.

---

## 15. Risks

- **Money math.** Tax and rounding are where POS bugs cost real money. The totals code needs thorough tests, especially inclusive-price paths.
- **Hardware.** Printers, scanners and cash drawers behave differently by model and browser. Test one of each early.
- **Scope creep.** Restaurant and multi-branch features are separate products.
- **Authorization gaps.** Hiding a button is not security. Every action needs a server check.
- **Drift from the kit in the hand-written mirror.** Nothing is converted, so props cannot be stripped by a tool, but a mistyped runtime prop or a half-copied sidebar behavior fails quietly. Open every primitive with all its variants and run the side-by-side check against the kit (section 7.6).
- **Hand-set-up toolchain.** Versions, plugin options and CSS tokens come from the reference kit at the recorded commit, not from memory. A mismatched Inertia, Vue or Vite plugin version fails at build or runtime in non-obvious ways. Commit `package-lock.json` and run the smoke test (section 7.5) before any feature work.
- **Design rules written for marketing pages.** Large whitespace, entry animations and heavy motion slow down a cashier terminal. Section 7.4 lists which rules are applied and which are skipped.
- **Third-party skill files.** They are instructions an AI agent follows. Read the ones you enable. The lockfile hashes could not be reproduced against the GitHub history, so installed copies are unverified.

---

## 16. Status of the code written so far

Files produced during planning (not yet run; PHP was not available to execute or syntax-check them):

```
app/Services/Resolvers/RouteMacroService.php   copied from textbitz
app/Enums/InertiaControllerNames.php           POS cases
app/Http/Controllers/PosController.php         example index()
app/Http/Middleware/EnsureModuleAccess.php
app/Console/Commands/CreateSuperAdmin.php       pos:create-admin
app/Services/Sale/                             SaleService, SaleItems, SaleTotals,
                                               SalePayments, SaleStock, SaleReceiptText
routes/web.php, routes/inertia-pages.php
config/permissions.php, config/pos.php
resources/css/pos-theme.css                    theme tokens to paste into the kit's app.css
database/seeders/                              DatabaseSeeder, PermissionSeeder, UserSeeder,
                                               ProductSeeder, DemoSalesSeeder
```

Known gaps and assumptions:

- Migrations and models do not exist yet. Column names and model constants used in the code (`Sale::STATUS_*`, `Shift::STATUS_*`, `Payment::METHOD_*`, `StockMovement::TYPE_*`, `opening_float`, `counted_cash`, `variance`, `voided_by`, `pin`) are assumptions.
- `SalePayments`, `SaleTotals` and the seeders still use `Payment::METHOD_*` and `Sale::DISCOUNT_TYPE_*` constants and a `tax_rate_bps` column. These change when the Master File lands (payment method `type`, `taxes` table, `tax_id` on products, snapshot fields on sale items).
- `SaleTotals` assumes exclusive tax. It needs an inclusive branch driven by the tax's price basis.
- `makeReceiptNo()` counts today's sales and is not race-safe. Replace it with the locked counter table.
- `SaleReceiptText` reuses `CorporateInfo` from textbitz for the business name. Swap it if store details live elsewhere.
- `User` needs Spatie's `HasRoles` trait, and a `Category` model with `products.category_id` is new.
- `ShiftService::currentFor()` was dropped in favor of `Shift::initiateQuery()`, which scopes shifts to the logged-in cashier. Products and other shared data must not use `initiateQuery()`.

---

## 17. Next steps

1. Settle the open decisions in section 3, starting with the route helpers (Wayfinder or Ziggy, needed before step 0), price basis and install model.
2. Set up the environment by hand (section 7.5): reference kit checkout, plain Laravel, Inertia, Fortify, Vite and Tailwind in JavaScript, then the smoke test.
3. Write the plain JavaScript frontend that mirrors the kit's UI (section 7.6): `lib` and composables, hand-written `components/ui`, shell components, layouts, and the auth and settings pages. Verify it side by side against the kit.
4. Step 2 (POS layouts and theme) is implemented: `TerminalLayout`, the step 2 UI primitives, theme tokens, button/card variants, asymmetric dashboard, and custom 403/404 pages. Build and lint pass.
5. Apply the planned decisions: migrations and models, run the seeders and `php artisan pos:create-admin`, the route enum and `Route::action` macro, the `module` middleware, `client-api.php`, PIN login with the landing route, users and permissions, Master File, products and categories.
6. Core steps 5 to 7 are implemented in the application. Keep validating sales and tax calculations with explicit tests before production.

---

## References

Researched during planning. Check them again before relying on any detail, since vendors and regulations change.

- Laravel Vue starter kit: https://github.com/laravel/vue-starter-kit
- taste-skill (design skills, MIT): https://github.com/Leonxlnx/taste-skill
- Square, split tender payments: https://square.com/help/us/en/article/5097
- Odoo POS cash control (via Hibou): https://hibou.io/docs/point-of-sale-pos-67/pos-advanced-cash-control-1335
- Loyverse, shift management: https://help.loyverse.com/help/shift-management-loyverse-pos
- Loyverse, offline use: https://help.loyverse.com/help/offline-work-of-pos
- Inertia v3, server-side setup: https://inertiajs.com/docs/v3/installation/server-side-setup
- Inertia v3, client-side setup: https://www.inertiajs.com/docs/v3/installation/client-side-setup
- Laravel Wayfinder: https://github.com/laravel/wayfinder
