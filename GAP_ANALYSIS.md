# Pharmacy Conversion — Gap Analysis

**Project:** Sanitry (Laravel 10 SalePro-style ERP/POS) → Pharmacy Management System  
**Analysis date:** 2026-11-25  
**Stack (unchanged):** PHP 8.2, Laravel 10, Blade, MySQL, Spatie permissions, nwidart modules, jQuery/Bootstrap admin UI

## Classification Legend

| Class | Meaning |
|-------|---------|
| **A** | Existing and fully functional for general ERP |
| **B** | Exists but needs pharmacy-specific extension |
| **C** | Missing — must be implemented |
| **D** | Incomplete or bug risk |

---

## 1. Core platform

| Area | Status | Notes |
|------|--------|-------|
| Authentication & sessions | **A** | Login, roles, staff access |
| Spatie + `role_has_permissions` | **A** | Granular permissions; pharmacy permissions **C** |
| Multi-warehouse | **A** | `warehouses`, `product_warehouse` |
| General settings / currency / timezone | **B** | PKR/Karachi configurable; branding still Sanitry **B** |
| HRM, payroll, attendance | **A** | Retain as-is |
| Ecommerce / restaurant modules | **A** | Optional modules in `general_settings.modules` |

---

## 2. Product / medicine management

| Feature | Status | Gap |
|---------|--------|-----|
| Products CRUD, categories, brands, units | **A** | Reuse as medicines + non-medicine items |
| Barcode, print labels, CSV import | **A** | Extend CSV for pharmacy columns **B** |
| `wholesale_price`, `profit_margin`, MRP-like pricing | **B** | Add explicit `mrp`, pharmacy metadata **C** |
| Generic name, salt, manufacturer, dosage form | **C** | Not on `products` today |
| Prescription / controlled flags | **C** | |
| Medicine-specific search (generic, salt) | **C** | POS/search by code/name only **B** |
| Subcategories | **A** | `categories.parent_id` |
| Images & details | **A** | |

---

## 3. Units & pack conversion

| Feature | Status | Gap |
|---------|--------|-----|
| Base unit + operator + `operation_value` | **A** | Supports box/strip/tablet patterns **B** |
| Separate purchase/sale units | **A** | |
| Per-medicine pack definition UI | **B** | No dedicated “medicine units” screen **C** |
| Fractional indivisible unit guard | **D** | Partially enforced in POS math **B** |

---

## 4. Batch & expiry

| Feature | Status | Gap |
|---------|--------|-----|
| `product_batches` (batch_no, expired_date, qty) | **B** | Missing mfg date, status, pricing, bonus/damaged **C** |
| Batch on purchases/sales/transfers/returns | **A** | Wired through controllers |
| FEFO default selection | **D** | POS groups by product; arbitrary batch **C** |
| Block expired/recalled/quarantine sales | **D** | No status checks **C** |
| Multi-batch allocation on one sale line | **C** | |
| Legacy stock without batch | **B** | Reconciliation workflow **C** |

---

## 5. Inventory

| Feature | Status | Gap |
|---------|--------|-----|
| Stock ledger via transactions | **A** | |
| Adjustments, stock count, transfers | **A** | |
| Batch-wise warehouse qty | **A** | |
| Damaged / quarantine / disposal workflows | **C** | |
| Rack/shelf | **C** | |
| Batch stock movement audit table | **C** | |

---

## 6. Purchases & sales / POS

| Feature | Status | Gap |
|---------|--------|-----|
| Purchase with batch & expiry fields | **B** | Basic batch create only |
| Sales, returns, quotations | **A** | |
| POS (thermal, cash register, discounts) | **A** | Pharmacy UX & FEFO **B** |
| Prescription gate on controlled items | **C** | |
| Profit by batch cost | **B** | Uses average COGS **B** |

---

## 7. Prescriptions & patients

| Feature | Status | Gap |
|---------|--------|-----|
| Patients, doctors, prescriptions | **C** | Full module |
| Customer module | **A** | Optional link to patient profile **B** |

---

## 8. Expiry management

| Feature | Status | Gap |
|---------|--------|-----|
| Product expiry report | **A** | Basic list |
| Tiered alerts (30/60/90), disposal, recall | **C** | |
| Dashboard expiry widgets | **C** | |

---

## 9. Suppliers & customers

| Feature | Status | Gap |
|---------|--------|-----|
| Supplier ledger, payments, returns | **A** | |
| Distributor license fields | **B** | Partial columns on suppliers **B** |
| Customer credit, statements | **A** | |

---

## 10. Accounts & finance

| Feature | Status | Gap |
|---------|--------|-----|
| Accounts, payments, P&L, balance sheet reports | **A** | |
| Write-offs for expired/damaged stock | **C** | |

---

## 11. Dashboard & reports

| Feature | Status | Gap |
|---------|--------|-----|
| Revenue, profit, charts | **A** | |
| Pharmacy KPIs (near-expiry, medicine counts) | **C** | |
| Pharmacy report pack (controlled register, etc.) | **C** | Many reports exist in generic form **B** |

---

## 12. UI/UX

| Feature | Status | Gap |
|---------|--------|-----|
| Admin layout, sidebar, themes | **A** | |
| Pharmacy palette & terminology | **C** | Sanitry / “product” wording **B** |
| Dedicated sidebar structure per spec | **B** | |

---

## 13. Pakistan localization

| Feature | Status | Gap |
|---------|--------|-----|
| Currency, date format | **B** | Configurable; default not PK-focused |
| JazzCash / Easypaisa recording | **B** | Manual payment types **B** |
| Regulatory (DRAP/FBR) | **C** | Configurable settings only (no hardcoded rules) |

---

## 14. Testing & docs

| Feature | Status | Gap |
|---------|--------|-----|
| PHPUnit skeleton | **A** | |
| Pharmacy scenario tests | **C** | |

---

## Summary counts

- **Reuse as-is (A):** ~45 major capabilities  
- **Extend (B):** ~25 areas  
- **Build new (C):** ~35 pharmacy-specific capabilities  
- **Fix/enhance (D):** FEFO, expired-sale prevention, legacy batch reconciliation  

This conversion **extends** the existing `products` / `product_batches` / POS stack rather than replacing it.