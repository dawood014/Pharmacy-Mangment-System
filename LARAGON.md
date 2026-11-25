# Laragon setup — Pharmacy

## Virtual host

- **URL:** http://pharmacy.test (HTTPS: https://pharmacy.test)
- **Document root:** `D:\laragon\www\pharmacy\public`
- **Apache config:** `D:\laragon\etc\apache2\sites-enabled\auto.pharmacy.test.conf`

After pulling changes, reload Apache: **Laragon → Apache → Reload**.

## Hosts file (required once)

If `pharmacy.test` does not open, add the hostname:

1. Right-click `laragon-setup-hosts.bat` → **Run as administrator**, or  
2. Laragon → **Menu → Tools → Quick add → hosts** (if available), or  
3. Manually add to `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1      pharmacy.test         #laragon magic!
```

## Database

| Setting   | Value      |
|-----------|------------|
| Host      | localhost  |
| Port      | 3306       |
| Database  | `pharmacy` |
| Username  | `root`     |
| Password  | *(empty)*  |

`.env` is already configured for this database.

## Login

- **URL:** http://pharmacy.test
- **User:** `admin`
- **Password:** `admin`