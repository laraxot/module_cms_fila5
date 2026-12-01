---
title: "test smtp page"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-01
qmd: "test smtp page"
issues:
  - "https://github.com/laraxot/base_quaeris_fila5/issues/284"
discussions: []
status: draft
---

# Test SMTP nel progetto

> **Nota sicurezza (2026-12-01, #284):** una schermata storica con credenziali SMTP in chiaro e stata rimossa dai rami pubblici. Non reintrodurre screenshot di form con password leggibili.

E possibile testare una qualsiasi configurazione SMTP tramite la pagina di test del modulo Notify (accesso super-admin).

Il sistema rileva in automatico host, porta e username dalla configurazione di default; **la password non viene mai precompilata** e va digitata solo per il test.

## Test via Tinker

In alternativa alla pagina di test, e possibile utilizzare Tinker:

```php
Mail::raw('Test email content', function ($message) {
    $message->to('destinatario@example.com')
            ->subject('Test Email via Tinker');
});
```

## Troubleshooting

1. **Errore di connessione**: verificare host/porta e raggiungibilita del server.
2. **Errore di autenticazione**: controllare username e password (solo in `.env` / secret store, mai in screenshot).
3. **Timeout**: verificare firewall sulla porta SMTP.
4. **Errore SSL/TLS**: allineare `MAIL_ENCRYPTION` / `scheme`.

### Configurazione in `.env` (esempio senza segreti reali)

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username@example.com
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="il progetto"
```
