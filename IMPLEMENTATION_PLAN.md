# Pharmacy Conversion — Implementation Plan

## Principles

1. No destructive DB changes; nullable columns and new tables only.
2. Keep `products` as the canonical item record (medicine + non-medicine).
3. Hook pharmacy logic through services to avoid duplicating SalePro controller logic.
4. Enforce batch rules server-side (not only in POS JS).

---

## Phase 1 — Analysis (complete)

- Codebase review, `GAP_ANALYSIS.md`, this plan, `DEVELOPMENT_PROGRESS.md`.

## Phase 2 — Database & medicine metadata

**Migrations**

- Extend `products` with pharmacy fields (`is_medicine`, generic/manufacturer FKs, strength, dosage form, MRP, flags, rack/shelf, SKU, etc.).
- Extend `product_batches` with pricing, status, mfg date, supplier/purchase refs, bonus/damaged/returned qty.
- New tables: `medicine_generics`, `pharmaceutical_manufacturers`, `patients`, `doctors`, `prescriptions`, `prescription_items`, `pharmacy_settings`, `medicine_recalls`, `medicine_disposals`, `batch_stock_movements`, `sale_batch_allocations`.
- Extend `suppliers` with license/contact person fields.
- Permissions seed for pharmacy modules (roles 1 & 2).
- Branding migration: app name **Pharmacy**, theme `pharmacy.css`.

**Models**

- Eloquent models + relationships on `Product`, `ProductBatch`.

**UI**

- Medicine metadata partial on product create/edit (optional section).
- CRUD: generics, manufacturers.

**Tests**

- Migration smoke on empty DB.

## Phase 3 — Units, batches, inventory

- `UnitConversionService` wrapping existing `units` math.
- `FefoBatchSelector` + `BatchGuard` integrated into POS product load and `checkBatchAvailability`.
- `MedicineBatchController` — batch list, quarantine/recall actions.
- `LegacyStockReconciliationController` — assign batch/expiry to legacy qty.
- `batch_stock_movements` written on purchase/sale/adjustment (observer or service calls).

## Phase 4 — Purchases

- Extend batch upsert on purchase store/update with pharmacy batch fields.
- Bonus qty and effective cost in batch record.

## Phase 5 — POS & sales

- FEFO default batch per product at POS add-to-cart.
- Server-side block on expired/recalled/quarantine batches in `SaleController`.
- Multi-batch allocation service + `sale_batch_allocations` for split lines.
- Prescription-required check before finalize (link to prescription module).

## Phase 6 — Expiry, recall, disposal

- `ExpiryManagementController`: expired / 30 / 60 / 90 day views, color codes.
- Recall and disposal records; block sales for recalled batches.

## Phase 7 — Prescriptions, patients, doctors

- Full CRUD, file upload for prescription image/PDF, link sale to prescription.
- Pharmacist approval workflow.

## Phase 8 — Accounting integration

- Expired/damaged write-off vouchers via existing expense/adjustment patterns.
- Ensure purchase/sale/return still post single ledger entries.

## Phase 9 — Dashboard, reports, notifications, permissions

- `DashboardMetrics` service + dashboard cards.
- Pharmacy reports (extend `ReportController` or dedicated controllers).
- Notifications for low stock, expiry (reuse `notifications` if present).

## Phase 10 — UI/UX

- `custom-pharmacy.css`, `style.pharmacy.css`, sidebar restructure, terminology in translations.

## Phase 11 — Testing & documentation

- Feature tests: FEFO, expired block, unit conversion, prescription gate.
- `README.md`, migration guide, testing report.

---

## Dependencies

| Dependency | Usage |
|------------|--------|
| Existing `ProductBatch`, `Product_Warehouse` | Batch stock |
| `SaleController`, `PurchaseController` | Transaction hooks |
| `maatwebsite/excel` | Medicine import/export |
| Spatie permissions | New module gates |

---

## Testing strategy

1. **Unit:** `FefoBatchSelector`, `BatchGuard`, `UnitConversionService`.
2. **Feature:** HTTP tests for prescription CRUD, expiry lists (auth as admin).
3. **Manual regression:** Existing sale/purchase without batch unchanged.
4. **Concurrency:** Two parallel sales on same batch (DB transaction + row lock on batch qty).

---

## Rollback

- Each migration implements `down()` dropping only new columns/tables (not data-bearing core tables).
- Batch `status` defaults to `active` for existing rows.